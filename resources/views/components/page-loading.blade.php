@php
    $inApp = auth()->check() && ! request()->routeIs('login', 'register', 'password.*', 'verification.*');
@endphp
<div class="page-loading {{ $inApp ? 'page-loading-app' : 'page-loading-guest' }}" data-page-loading data-variant="default" role="status" aria-live="polite" aria-label="Memuat halaman">
    <div aria-hidden="true">
        @if ($inApp)
            <div class="pl-view" data-skeleton="dashboard">
                <div class="pl-banner">
                    <div class="skeleton pl-on-dark" style="height: 14px; width: 150px"></div>
                    <div class="skeleton pl-on-dark" style="height: 34px; width: min(420px, 70%)"></div>
                    <div class="skeleton pl-on-dark" style="height: 14px; width: min(520px, 90%)"></div>
                    <div class="pl-row">
                        <div class="skeleton pl-on-dark" style="height: 32px; width: 150px; border-radius: 99px"></div>
                        <div class="skeleton pl-on-dark" style="height: 32px; width: 130px; border-radius: 99px"></div>
                        <div class="skeleton pl-on-dark" style="height: 32px; width: 170px; border-radius: 99px"></div>
                    </div>
                </div>
                <div class="pl-grid pl-grid-4">
                    @for ($i = 0; $i < 4; $i++)
                        <div class="pl-card pl-stat">
                            <div class="skeleton" style="height: 42px; width: 42px; border-radius: 12px"></div>
                            <div class="pl-stack"><div class="skeleton" style="height: 12px; width: 60%"></div><div class="skeleton" style="height: 24px; width: 40%"></div></div>
                        </div>
                    @endfor
                </div>
                <div class="pl-grid pl-grid-3">
                    @for ($i = 0; $i < 3; $i++)
                        <div class="pl-card">
                            <div class="skeleton" style="height: 120px; border-radius: 12px"></div>
                            <div class="skeleton" style="height: 18px; width: 70%"></div>
                            <div class="skeleton" style="height: 12px; width: 90%"></div>
                            <div class="pl-row"><div class="skeleton" style="height: 36px; flex: 1; border-radius: 10px"></div></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="pl-view" data-skeleton="table">
                <div class="pl-head">
                    <div class="skeleton" style="height: 12px; width: 120px"></div>
                    <div class="skeleton" style="height: 30px; width: min(320px, 60%)"></div>
                    <div class="skeleton" style="height: 14px; width: min(520px, 90%)"></div>
                </div>
                <div class="pl-card pl-table">
                    <div class="pl-row pl-toolbar">
                        <div class="skeleton" style="height: 38px; width: min(260px, 100%); border-radius: 10px"></div>
                        <div class="skeleton" style="height: 38px; width: 120px; border-radius: 10px"></div>
                    </div>
                    <div class="pl-tr pl-th">
                        @for ($c = 0; $c < 5; $c++)<div class="skeleton" style="height: 11px; width: 60%"></div>@endfor
                    </div>
                    @for ($r = 0; $r < 7; $r++)
                        <div class="pl-tr">
                            <div class="pl-row"><div class="skeleton" style="height: 34px; width: 34px; border-radius: 50%; flex: none"></div><div class="skeleton" style="height: 13px; width: 70%"></div></div>
                            <div class="skeleton" style="height: 13px; width: 75%"></div>
                            <div class="skeleton" style="height: 13px; width: 60%"></div>
                            <div class="skeleton" style="height: 22px; width: 80px; border-radius: 99px"></div>
                            <div class="skeleton" style="height: 30px; width: 70px; border-radius: 8px"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <div class="pl-view" data-skeleton="list">
                <div class="pl-head">
                    <div class="skeleton" style="height: 12px; width: 120px"></div>
                    <div class="skeleton" style="height: 30px; width: min(320px, 60%)"></div>
                    <div class="skeleton" style="height: 14px; width: min(520px, 90%)"></div>
                </div>
                <div class="pl-row pl-toolbar">
                    <div class="skeleton" style="height: 40px; width: 150px; border-radius: 10px"></div>
                    <div class="skeleton" style="height: 40px; width: 130px; border-radius: 10px"></div>
                </div>
                @for ($r = 0; $r < 5; $r++)
                    <div class="pl-card pl-item">
                        <div class="skeleton" style="height: 46px; width: 46px; border-radius: 13px; flex: none"></div>
                        <div class="pl-stack" style="flex: 1">
                            <div class="skeleton" style="height: 16px; width: 45%"></div>
                            <div class="skeleton" style="height: 12px; width: 75%"></div>
                        </div>
                        <div class="skeleton" style="height: 34px; width: 90px; border-radius: 10px"></div>
                    </div>
                @endfor
            </div>

            <div class="pl-view" data-skeleton="form">
                <div class="pl-head">
                    <div class="skeleton" style="height: 12px; width: 120px"></div>
                    <div class="skeleton" style="height: 30px; width: min(300px, 60%)"></div>
                    <div class="skeleton" style="height: 14px; width: min(480px, 90%)"></div>
                </div>
                <div class="pl-grid pl-grid-form">
                    <div class="pl-card">
                        <div class="skeleton" style="height: 18px; width: 35%"></div>
                        @for ($f = 0; $f < 4; $f++)
                            <div class="pl-stack"><div class="skeleton" style="height: 12px; width: 25%"></div><div class="skeleton" style="height: 44px; border-radius: 10px"></div></div>
                        @endfor
                        <div class="skeleton" style="height: 42px; width: 150px; border-radius: 10px"></div>
                    </div>
                    <div class="pl-card">
                        <div class="skeleton" style="height: 18px; width: 50%"></div>
                        @for ($f = 0; $f < 3; $f++)
                            <div class="skeleton" style="height: 14px; width: {{ 90 - $f * 10 }}%"></div>
                        @endfor
                        <div class="skeleton" style="height: 120px; border-radius: 12px"></div>
                    </div>
                </div>
            </div>

            <div class="pl-view" data-skeleton="default">
                <div class="pl-head">
                    <div class="skeleton" style="height: 12px; width: 120px"></div>
                    <div class="skeleton" style="height: 30px; width: min(320px, 60%)"></div>
                    <div class="skeleton" style="height: 14px; width: min(520px, 90%)"></div>
                </div>
                <div class="pl-card">
                    <div class="skeleton" style="height: 16px; width: 30%"></div>
                    <div class="skeleton" style="height: 14px"></div>
                    <div class="skeleton" style="height: 14px; width: 92%"></div>
                    <div class="skeleton" style="height: 14px; width: 80%"></div>
                </div>
            </div>
        @else
            <div class="pl-auth">
                <div class="pl-card pl-auth-card">
                    <div class="skeleton" style="height: 12px; width: 140px"></div>
                    <div class="skeleton" style="height: 30px; width: 55%"></div>
                    <div class="skeleton" style="height: 13px; width: 85%"></div>
                    <div class="pl-stack"><div class="skeleton" style="height: 12px; width: 28%"></div><div class="skeleton" style="height: 48px; border-radius: 12px"></div></div>
                    <div class="pl-stack"><div class="skeleton" style="height: 12px; width: 28%"></div><div class="skeleton" style="height: 48px; border-radius: 12px"></div></div>
                    <div class="skeleton" style="height: 50px; border-radius: 12px"></div>
                </div>
            </div>
        @endif
    </div>
    <span class="sr-only">Memuat halaman...</span>
</div>
