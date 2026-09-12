<x-app-layout>
    <div class="p-8 max-w-[1200px] mx-auto space-y-8">
        
        <!-- Header Section -->
        <div class="flex flex-col md:flex-row items-start md:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl font-black text-white">Good morning, {{ explode(' ', Auth::user()->name)[0] }}👋to mrkrishna.site</h1>
                <p class="text-[15px] text-slate-400 mt-1 font-medium">Here's what's happening with your API today.</p>
            </div>
            
            <div class="flex items-center gap-3 px-4 py-2.5 rounded-xl border {{ $apiUser ? 'border-emerald-500/20 bg-emerald-500/10' : 'border-amber-500/20 bg-amber-500/10' }} backdrop-blur-sm">
                <span class="w-2.5 h-2.5 rounded-full {{ $apiUser ? 'bg-emerald-500' : 'bg-amber-500 animate-pulse' }}"></span>
                <span class="text-sm font-bold {{ $apiUser ? 'text-emerald-500' : 'text-amber-500' }}">{{ $apiUser ? 'IMAP Configured' : 'IMAP Not Configured' }}</span>
                <a href="{{ route('integrations') }}" class="ml-2 {{ $apiUser ? 'bg-emerald-500' : 'bg-amber-500' }} text-black text-xs font-black px-4 py-1.5 rounded-lg hover:opacity-90 hover:-translate-y-0.5 transition-all">
                    {{ $apiUser ? 'Manage' : 'Configure' }}
                </a>
            </div>
        </div>

        <!-- Membership Status -->
        <div class="rounded-2xl border {{ $membershipStatus->value === 'active' ? 'border-emerald-500/20 bg-emerald-500/10' : ($membershipStatus->value === 'trial' ? 'border-amber-500/20 bg-amber-500/10' : 'border-rose-500/20 bg-rose-500/10') }} p-5 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <div class="text-xs font-black uppercase tracking-widest {{ $membershipStatus->value === 'active' ? 'text-emerald-400' : ($membershipStatus->value === 'trial' ? 'text-amber-400' : 'text-rose-400') }}">
                    {{ $membershipStatus->label() }}
                </div>
                <div class="mt-1 text-lg font-black text-white">
                    @if($membershipStatus->value === 'trial')
                        {{ $membershipDaysRemaining }} {{ $membershipDaysRemaining === 1 ? 'day' : 'days' }} left in your free trial
                    @elseif($membershipStatus->value === 'active')
                        Exclusive membership active · {{ $membershipDaysRemaining }} {{ $membershipDaysRemaining === 1 ? 'day' : 'days' }} remaining
                    @else
                        Gateway access is locked
                    @endif
                </div>
            </div>
            <a href="{{ route('subscription') }}" class="shrink-0 inline-flex justify-center rounded-xl px-4 py-2.5 {{ $membershipStatus->value === 'active' ? 'bg-emerald-500 text-black' : 'bg-amber-500 text-black' }} text-sm font-black hover:opacity-90">
                {{ $membershipStatus->value === 'active' ? 'Manage Membership' : 'View Membership' }}
            </a>
        </div>

        <!-- 4 Stats Cards -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Total Requests -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group hover:-translate-y-1 hover:shadow-[0_10px_40px_-10px_rgba(59,130,246,0.3)] hover:border-blue-500/30 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-blue-500/10 rounded-full blur-2xl group-hover:bg-blue-500/20 group-hover:scale-110 transition-all duration-500"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest group-hover:text-blue-400 transition-colors">Total Requests</div>
                    <div class="w-10 h-10 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(59,130,246,0.3)] group-hover:shadow-[0_0_30px_rgba(59,130,246,0.5)] transition-all">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-white leading-none relative z-10">{{ number_format($stats['total_requests']) }}</div>
            </div>

            <!-- Successful -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group hover:-translate-y-1 hover:shadow-[0_10px_40px_-10px_rgba(16,185,129,0.3)] hover:border-emerald-500/30 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 group-hover:scale-110 transition-all duration-500"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest group-hover:text-emerald-400 transition-colors">Successful</div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.3)] group-hover:shadow-[0_0_30px_rgba(16,185,129,0.5)] transition-all">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-white leading-none relative z-10">{{ number_format($stats['successful']) }}</div>
            </div>

            <!-- Failed / Pending -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group hover:-translate-y-1 hover:shadow-[0_10px_40px_-10px_rgba(239,68,68,0.3)] hover:border-red-500/30 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-24 h-24 bg-red-500/10 rounded-full blur-2xl group-hover:bg-red-500/20 group-hover:scale-110 transition-all duration-500"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-bold text-slate-400 uppercase tracking-widest group-hover:text-red-400 transition-colors">Failed / Pending</div>
                    <div class="w-10 h-10 rounded-xl bg-red-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(239,68,68,0.3)] group-hover:shadow-[0_0_30px_rgba(239,68,68,0.5)] transition-all">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-white leading-none relative z-10">{{ number_format($stats['failed']) }}</div>
            </div>

            <!-- Total Revenue -->
            <div class="glass-panel rounded-2xl p-6 flex flex-col justify-between h-[140px] relative overflow-hidden group border border-emerald-500/20 bg-emerald-500/5 hover:-translate-y-1 hover:shadow-[0_10px_40px_-10px_rgba(16,185,129,0.4)] hover:border-emerald-500/50 transition-all duration-300">
                <div class="absolute -right-4 -top-4 w-32 h-32 bg-emerald-500/20 rounded-full blur-3xl group-hover:bg-emerald-500/30 group-hover:scale-110 transition-all duration-500"></div>
                <div class="flex items-start justify-between relative z-10">
                    <div class="text-xs font-black text-emerald-500 uppercase tracking-widest">Total Revenue</div>
                    <div class="w-10 h-10 rounded-xl bg-emerald-500 text-white flex items-center justify-center shadow-[0_0_20px_rgba(16,185,129,0.5)] group-hover:shadow-[0_0_30px_rgba(16,185,129,0.7)] transition-all">
                        <svg class="w-5 h-5 group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                </div>
                <div class="text-[2rem] font-black text-emerald-400 leading-none relative z-10 drop-shadow-[0_0_10px_rgba(52,211,153,0.3)]">₹{{ number_format($stats['revenue'], 2) }}</div>
            </div>
        </div>

        <!-- Chart Section -->
        <div class="glass-panel rounded-2xl p-6 shadow-2xl relative">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between mb-8 gap-4">
                <div>
                    <h2 id="chart-title" class="text-lg font-black text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg>
                        Activity — Last 7 Days
                    </h2>
                    <p class="text-sm text-slate-400 mt-1 font-medium">API requests and revenue over time</p>
                </div>
                
                <div class="flex flex-col sm:flex-row items-start sm:items-center gap-4">
                    <div class="flex items-center gap-3">
                        <button id="toggle-revenue" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-blue-500/30 bg-blue-500/10 text-xs font-bold text-blue-400 hover:bg-blue-500/20 transition-colors">
                            <span class="w-2 h-2 rounded-full bg-blue-500"></span> Revenue
                        </button>
                        <button id="toggle-requests" class="flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-purple-500/30 bg-purple-500/10 text-xs font-bold text-purple-400 hover:bg-purple-500/20 transition-colors">
                            <span class="w-2 h-2 rounded-full bg-purple-500"></span> Requests
                        </button>
                    </div>
                    
                    <div class="flex bg-black/40 border border-white/5 p-1 rounded-lg">
                        <button class="filter-btn active px-3 py-1 rounded-md bg-white/10 shadow-sm text-xs font-black text-white" data-days="7D">7D</button>
                        <button class="filter-btn px-3 py-1 rounded-md text-xs font-bold text-slate-500 hover:text-white transition-colors" data-days="15D">15D</button>
                        <button class="filter-btn px-3 py-1 rounded-md text-xs font-bold text-slate-500 hover:text-white transition-colors" data-days="30D">30D</button>
                    </div>
                </div>
            </div>

            <!-- Canvas for Chart.js -->
            <div class="w-full h-[320px]">
                <canvas id="activityChart"></canvas>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="glass-panel rounded-2xl p-6 shadow-2xl">
            <div class="flex items-center justify-between mb-6">
                <div>
                    <h2 class="text-lg font-black text-white flex items-center gap-2">
                        <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                        Recent Transactions
                    </h2>
                    <p class="text-sm text-slate-400 mt-1 font-medium">Your last 10 orders</p>
                </div>
            </div>
            @if($recentTransactions->isEmpty())
                <!-- Empty state -->
                <div class="flex flex-col items-center justify-center py-16 text-center border-t border-white/5">
                    <div class="w-16 h-16 bg-white/5 rounded-full flex items-center justify-center mb-4 text-slate-500">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                    </div>
                    <p class="text-base font-bold text-slate-400">No transactions found.</p>
                    <p class="text-sm text-slate-500 mt-1 font-medium">Start making API calls to see data here.</p>
                </div>
            @else
                <div class="overflow-x-auto border-t border-white/5">
                    <table class="w-full text-left text-sm text-slate-300">
                        <thead class="bg-white/5 border-b border-white/10 text-xs uppercase font-bold text-slate-400">
                            <tr>
                                <th class="px-6 py-4">Transaction Details</th>
                                <th class="px-6 py-4">Amount</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4">Date</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/5">
                            @foreach($recentTransactions as $txn)
                            <tr class="hover:bg-white/[0.04] hover:shadow-[inset_4px_0_0_rgba(245,158,11,1)] transition-all cursor-pointer group">
                                <td class="px-6 py-4">
                                    <div class="font-mono text-white font-bold mb-1 group-hover:text-amber-500 transition-colors">{{ $txn->order_id }}</div>
                                    <div class="text-xs text-slate-500 font-mono flex items-center gap-2">
                                        <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path></svg>
                                        UTR: {{ $txn->utr ?? 'N/A' }}
                                    </div>
                                </td>
                                <td class="px-6 py-4 font-black text-white text-base">₹{{ number_format($txn->amount / 100, 2) }}</td>
                                <td class="px-6 py-4">
                                    @if($txn->status == 'success')
                                        <span class="bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 text-[11px] uppercase tracking-wider font-bold px-3 py-1.5 rounded-lg flex items-center w-max gap-1.5 shadow-[0_0_15px_rgba(16,185,129,0.15)]">
                                            <div class="w-1.5 h-1.5 rounded-full bg-emerald-400 shadow-[0_0_5px_#34d399]"></div> SUCCESS
                                        </span>
                                    @elseif($txn->status == 'failed')
                                        <span class="bg-rose-500/20 text-rose-400 border border-rose-500/30 text-[11px] uppercase tracking-wider font-bold px-3 py-1.5 rounded-lg flex items-center w-max gap-1.5 shadow-[0_0_15px_rgba(225,29,72,0.15)]">
                                            <div class="w-1.5 h-1.5 rounded-full bg-rose-400 shadow-[0_0_5px_#fb7185]"></div> FAILED
                                        </span>
                                    @else
                                        <span class="bg-amber-500/20 text-amber-500 border border-amber-500/30 text-[11px] uppercase tracking-wider font-bold px-3 py-1.5 rounded-lg flex items-center w-max gap-1.5 shadow-[0_0_15px_rgba(245,158,11,0.15)]">
                                            <div class="w-1.5 h-1.5 rounded-full bg-amber-400 shadow-[0_0_5px_#fbbf24] animate-pulse"></div> PENDING
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-slate-500 font-medium">{{ $txn->created_at->diffForHumans() }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

    <!-- Chart.js Script -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        const ctx = document.getElementById('activityChart').getContext('2d');
        
        // Define gradient
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(59, 130, 246, 0.5)'); // blue-500
        gradient.addColorStop(1, 'rgba(59, 130, 246, 0)');
        
        const allChartData = {!! json_encode($chartData) !!};
        let currentInterval = '7D';
        let showRevenue = true;
        let showRequests = true;

        const chart = new Chart(ctx, {
            type: 'line',
            data: {
                labels: allChartData['7D']['labels'],
                datasets: [
                    {
                        label: 'Revenue',
                        data: allChartData['7D']['revenue'],
                        borderColor: '#3b82f6', // blue-500
                        backgroundColor: gradient,
                        borderWidth: 2,
                        pointBackgroundColor: '#0a0a0a',
                        pointBorderColor: '#3b82f6',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        fill: true,
                        tension: 0.4
                    },
                    {
                        label: 'Requests',
                        data: allChartData['7D']['requests'],
                        borderColor: '#a855f7', // purple-500
                        backgroundColor: 'transparent',
                        borderWidth: 2,
                        borderDash: [5, 5],
                        pointBackgroundColor: '#0a0a0a',
                        pointBorderColor: '#a855f7',
                        pointBorderWidth: 2,
                        pointRadius: 4,
                        pointHoverRadius: 6,
                        tension: 0.4
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        padding: 12,
                        titleFont: { size: 13, family: "'Outfit', sans-serif", weight: 'bold' },
                        bodyFont: { size: 12, family: "'Outfit', sans-serif", weight: '500' },
                        borderColor: 'rgba(255,255,255,0.1)',
                        borderWidth: 1,
                        callbacks: {
                            label: function(context) {
                                let label = context.dataset.label || '';
                                if (label) {
                                    label += ': ';
                                }
                                if (context.parsed.y !== null) {
                                    label += context.dataset.label === 'Revenue' ? '₹' + context.parsed.y.toFixed(2) : context.parsed.y + ' reqs';
                                }
                                return label;
                            }
                        }
                    }
                },
                scales: {
                    x: {
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            font: { family: "'Outfit', sans-serif", size: 12, weight: '500' },
                            color: '#64748b' // slate-500
                        }
                    },
                    y: {
                        grid: {
                            color: 'rgba(255, 255, 255, 0.05)',
                            drawBorder: false,
                            borderDash: [5, 5]
                        },
                        ticks: {
                            font: { family: "'Outfit', sans-serif", size: 12, weight: '500' },
                            color: '#64748b',
                            callback: function(value) {
                                return '₹' + value;
                            },
                            stepSize: 0.2,
                            min: -1.0,
                            max: 1.0
                        }
                    },
                    y1: {
                        position: 'right',
                        grid: { display: false, drawBorder: false },
                        ticks: {
                            font: { family: "'Outfit', sans-serif", size: 12, weight: '500' },
                            color: '#64748b',
                            stepSize: 0.2,
                            min: -1.0,
                            max: 1.0
                        }
                    }
                },
                interaction: {
                    mode: 'index',
                    intersect: false,
                },
            }
        });
        // Toggle logic
        function updateChart() {
            chart.data.labels = allChartData[currentInterval]['labels'];
            chart.data.datasets[0].data = showRevenue ? allChartData[currentInterval]['revenue'] : [];
            chart.data.datasets[1].data = showRequests ? allChartData[currentInterval]['requests'] : [];
            chart.update();
        }

        document.getElementById('toggle-revenue').addEventListener('click', function() {
            showRevenue = !showRevenue;
            this.style.opacity = showRevenue ? '1' : '0.5';
            updateChart();
        });

        document.getElementById('toggle-requests').addEventListener('click', function() {
            showRequests = !showRequests;
            this.style.opacity = showRequests ? '1' : '0.5';
            updateChart();
        });

        document.querySelectorAll('.filter-btn').forEach(btn => {
            btn.addEventListener('click', function() {
                // Update active styling
                document.querySelectorAll('.filter-btn').forEach(b => {
                    b.classList.remove('bg-white/10', 'shadow-sm', 'font-black', 'text-white');
                    b.classList.add('font-bold', 'text-slate-500');
                });
                this.classList.add('bg-white/10', 'shadow-sm', 'font-black', 'text-white');
                this.classList.remove('font-bold', 'text-slate-500');

                // Update Chart
                currentInterval = this.getAttribute('data-days');
                document.getElementById('chart-title').innerHTML = `<svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path></svg> Activity — Last ${currentInterval.replace('D', ' Days')}`;
                updateChart();
            });
        });
    </script>
</x-app-layout>
