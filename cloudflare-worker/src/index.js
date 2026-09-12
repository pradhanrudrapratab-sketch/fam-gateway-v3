const encoder = new TextEncoder();

async function hmacSha256Hex(secret, message) {
  const key = await crypto.subtle.importKey(
    "raw",
    encoder.encode(secret),
    { name: "HMAC", hash: "SHA-256" },
    false,
    ["sign"],
  );

  const signature = await crypto.subtle.sign("HMAC", key, encoder.encode(message));
  return [...new Uint8Array(signature)]
    .map((byte) => byte.toString(16).padStart(2, "0"))
    .join("");
}

async function triggerLaravel(task, env) {
  const timestamp = Math.floor(Date.now() / 1000).toString();
  const signature = await hmacSha256Hex(
    env.CLOUDFLARE_SCHEDULER_SECRET,
    `${timestamp}.${task}`,
  );

  const url = new URL("/internal/scheduler", env.RENDER_APP_URL).toString();
  const response = await fetch(url, {
    method: "POST",
    headers: {
      "Accept": "application/json",
      "Content-Type": "application/json",
      "X-Fam-Scheduler-Task": task,
      "X-Fam-Scheduler-Timestamp": timestamp,
      "X-Fam-Scheduler-Signature": signature,
    },
    body: "{}",
  });

  const body = await response.text();
  if (!response.ok && response.status !== 202) {
    throw new Error(`Laravel scheduler returned HTTP ${response.status}: ${body.slice(0, 500)}`);
  }

  console.log(JSON.stringify({ task, status: response.status, body: body.slice(0, 2000) }));
}

export default {
  async scheduled(controller, env, ctx) {
    // The every-5-minute trigger performs subscription verification and drains
    // a bounded queue batch. The hourly trigger additionally synchronizes
    // membership state. Both calls are authenticated with a timestamped HMAC.
    const task = controller.cron === "0 * * * *" ? "hourly" : "frequent";
    await triggerLaravel(task, env);
  },

  async fetch(request, env) {
    // Keep the Worker itself non-public. This endpoint is useful only for
    // manual diagnostics from Cloudflare's dashboard/local development.
    if (request.method !== "POST") {
      return new Response("Method Not Allowed", { status: 405 });
    }

    try {
      await triggerLaravel("frequent", env);
      return Response.json({ status: "ok" });
    } catch (error) {
      console.error(error);
      return Response.json({ status: "error" }, { status: 502 });
    }
  },
};
