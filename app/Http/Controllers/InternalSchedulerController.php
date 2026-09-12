<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Cache;
use Symfony\Component\HttpFoundation\Response;

class InternalSchedulerController extends Controller
{
    public function run(Request $request)
    {
        $task = (string) $request->header('X-Fam-Scheduler-Task', 'frequent');
        if (!in_array($task, ['frequent', 'hourly'], true)) {
            return response()->json(['status' => 'error', 'message' => 'Unknown scheduler task.'], 400);
        }

        $timestamp = (string) $request->header('X-Fam-Scheduler-Timestamp', '');
        $signature = (string) $request->header('X-Fam-Scheduler-Signature', '');
        $secret = (string) config('famgateway.scheduler.secret');

        if ($secret === '' || !ctype_digit($timestamp) || $signature === '') {
            return response()->json(['status' => 'error'], 401);
        }

        $timestampInt = (int) $timestamp;
        if (abs(time() - $timestampInt) > (int) config('famgateway.scheduler.max_skew_seconds', 300)) {
            return response()->json(['status' => 'error', 'message' => 'Expired scheduler request.'], 401);
        }

        $expected = hash_hmac('sha256', $timestamp . '.' . $task, $secret);
        if (!hash_equals($expected, $signature)) {
            return response()->json(['status' => 'error'], 401);
        }

        $lock = Cache::lock('fam-gateway:scheduler:' . $task, 240);
        if (!$lock->get()) {
            return response()->json(['status' => 'busy'], 202);
        }

        try {
            $results = [];

            if ($task === 'frequent') {
                $results['subscription'] = $this->runCommand('subscription:verify');
            } else {
                $results['membership'] = $this->runCommand('membership:sync');
            }

            // The free Render architecture has no permanent worker. Drain a small
            // bounded batch from the persistent Supabase-backed queue instead.
            $results['queue'] = $this->runCommand('queue:work', [
                '--stop-when-empty' => true,
                '--max-jobs' => (int) config('famgateway.scheduler.queue_max_jobs', 5),
                '--tries' => 3,
                '--timeout' => (int) config('famgateway.scheduler.queue_timeout', 20),
            ]);

            return response()->json([
                'status' => 'ok',
                'task' => $task,
                'results' => $results,
            ]);
        } finally {
            optional($lock)->release();
        }
    }

    private function runCommand(string $command, array $parameters = []): array
    {
        $exitCode = Artisan::call($command, $parameters);

        return [
            'exit_code' => $exitCode,
            'output' => trim(Artisan::output()),
        ];
    }
}
