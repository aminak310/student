@extends('layouts.app')

@section('content')
<style>
    .student-hero {
        min-height: 205px;
        border-radius: 22px;
        background:
            linear-gradient(90deg, rgba(20, 67, 180, 0.98) 0%, rgba(39, 103, 210, 0.82) 50%, rgba(80, 157, 229, 0.72) 100%),
            linear-gradient(135deg, #1f59bd, #7eb8ed);
        overflow: hidden;
        position: relative;
        color: #fff;
        padding: 38px 42px;
        margin-bottom: 28px;
        box-shadow: 0 14px 28px rgba(48, 105, 194, 0.10);
    }

    .student-hero::before {
        content: "";
        position: absolute;
        right: -70px;
        bottom: -125px;
        width: 720px;
        height: 250px;
        background:
            linear-gradient(140deg, transparent 37%, rgba(255,255,255,.94) 38%, rgba(255,255,255,.94) 42%, transparent 43%),
            linear-gradient(220deg, transparent 35%, rgba(221,235,246,.95) 36%, rgba(221,235,246,.95) 43%, transparent 44%),
            linear-gradient(150deg, #a8cdf3 10%, #82b8e8 55%, #cbe5f8 56%, #7dadde 100%);
        clip-path: polygon(0 100%, 25% 32%, 38% 75%, 55% 18%, 68% 68%, 82% 30%, 100% 100%);
        opacity: .95;
    }

    .student-hero::after {
        content: "🎓";
        position: absolute;
        right: 70px;
        bottom: 18px;
        font-size: 76px;
        filter: drop-shadow(0 8px 10px rgba(11, 69, 150, .22));
    }

    .student-hero-copy { position: relative; z-index: 2; }
    .student-hero h1 { font-size: 48px; line-height: 1; margin: 4px 0 10px; font-weight: 800; }
    .student-hero p { font-size: 17px; margin: 0; opacity: .95; }

    .stat-grid { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 16px; margin-bottom: 24px; }

    .student-stat {
        min-height: 112px;
        border-radius: 16px;
        background: #fff;
        border: 1px solid #edf1f7;
        box-shadow: 0 8px 22px rgba(34, 73, 126, .08);
        display: flex;
        align-items: center;
        padding: 18px 20px;
        overflow: hidden;
        position: relative;
    }

    .student-stat::after {
        content: "";
        position: absolute;
        right: -18px;
        bottom: -30px;
        width: 180px;
        height: 72px;
        border-radius: 50%;
        transform: rotate(-8deg);
        opacity: .48;
    }

    .student-stat.total::after { background: #b8d3ff; }
    .student-stat.approved::after { background: #bff2d2; }
    .student-stat.pending::after { background: #ffe39a; }
    .student-stat.rejected::after { background: #ffc1d0; }

    .stat-icon-box {
        width: 58px;
        height: 58px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 30px;
        margin-right: 14px;
        position: relative;
        z-index: 2;
    }

    .student-stat.total .stat-icon-box { color: #3974df; background: #e8efff; }
    .student-stat.approved .stat-icon-box { color: #13a85a; background: #def7e9; }
    .student-stat.pending .stat-icon-box { color: #ed9a00; background: #fff1c9; }
    .student-stat.rejected .stat-icon-box { color: #e94260; background: #ffe3ea; }

    .stat-copy { position: relative; z-index: 2; }
    .stat-copy span { color: #172554; font-weight: 700; display: block; }
    .stat-copy strong { color: #172554; font-size: 38px; line-height: 1.05; display: block; }

    .student-articles-card {
        border: 0;
        border-radius: 18px;
        background: #fff;
        box-shadow: 0 10px 26px rgba(34, 73, 126, .07);
        overflow: hidden;
    }

    .student-articles-header {
        min-height: 86px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        padding: 18px 24px;
        border-bottom: 1px solid #edf1f7;
    }

    .student-articles-title {
        color: #172554;
        font-size: 24px;
        font-weight: 800;
        margin: 0;
    }

    .student-articles-title i { color: #3974df; margin-right: 10px; }

    .new-article-btn {
        border: 0;
        border-radius: 10px;
        background: #3974df;
        color: #fff;
        font-weight: 700;
        padding: 10px 18px;
        box-shadow: 0 7px 14px rgba(57, 116, 223, .18);
    }

    .new-article-btn:hover { background: #2f66c9; color: #fff; }

    .student-table { margin: 0; color: #172554; }
    .student-table thead th {
        background: #eaf1fc;
        color: #172554;
        border: 0;
        padding: 14px 20px;
        font-weight: 800;
    }

    .student-table tbody td {
        border-color: #edf1f7;
        padding: 15px 20px;
        vertical-align: middle;
    }

    .status-pill { border: 0; border-radius: 999px; padding: 8px 13px; font-weight: 700; }

    .status-approved { background: #d8f5e4; color: #16814a; }
    .status-pending { background: #ffe3a6; color: #75520a; }
    .status-rejected { background: #ffc7d2; color: #a72743; }

    .view-btn {
        border: 2px solid #3974df;
        color: #3974df;
        background: #fff;
        border-radius: 999px;
        font-weight: 700;
        padding: 7px 15px;
    }

    .view-btn:hover { background: #3974df; color: #fff; }

    @media (max-width: 1199.98px) { .stat-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
    @media (max-width: 575.98px) {
        .student-hero { min-height: 175px; padding: 28px 24px; }
        .student-hero h1 { font-size: 38px; }
        .student-hero p { font-size: 14px; }
        .student-hero::after { right: 20px; font-size: 50px; }
        .stat-grid { grid-template-columns: 1fr; }
        .student-articles-header { padding: 16px; }
    }
</style>

<div class="student-hero">
    <div class="student-hero-copy">
        <p>Welcome back,</p>
        <h1>{{ Auth::user()->name }} <span style="font-size:.7em">👋</span></h1>
        <p>Keep going! You're doing great in your studies.</p>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show shadow-sm border-0">
        <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="stat-grid">
    <div class="student-stat total">
        <div class="stat-icon-box"><i class="bi bi-file-earmark-text-fill"></i></div>
        <div class="stat-copy"><span>Total Articles</span><strong>{{ $totalArticles }}</strong></div>
    </div>

    <div class="student-stat approved">
        <div class="stat-icon-box"><i class="bi bi-check-circle-fill"></i></div>
        <div class="stat-copy"><span>Approved</span><strong>{{ $approvedCount }}</strong></div>
    </div>

    <div class="student-stat pending">
        <div class="stat-icon-box"><i class="bi bi-clock-fill"></i></div>
        <div class="stat-copy"><span>Pending</span><strong>{{ $pendingCount }}</strong></div>
    </div>

    <div class="student-stat rejected">
        <div class="stat-icon-box"><i class="bi bi-x-circle-fill"></i></div>
        <div class="stat-copy"><span>Rejected</span><strong>{{ $rejectedCount }}</strong></div>
    </div>
</div>

<div class="student-articles-card">
    <div class="student-articles-header">
        <h2 class="student-articles-title">
            <i class="bi bi-file-earmark-text-fill"></i>My Articles
        </h2>
        <a href="{{ route('user.articles.create') }}" class="btn new-article-btn">
            <i class="bi bi-plus-lg me-1"></i>New Article
        </a>
    </div>

    @if($articles->isEmpty())
        <div class="text-center text-muted py-5">
            <i class="bi bi-inbox fs-1 d-block mb-3"></i>
            <h6 class="fw-bold text-dark">No articles submitted yet</h6>
            <a href="{{ route('user.articles.create') }}" class="btn new-article-btn mt-2">Write Article</a>
        </div>
    @else
        <div class="table-responsive">
            <table class="table student-table align-middle">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Submitted</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($articles as $article)
                        <tr>
                            <td class="fw-semibold">{{ $article->id }}</td>
                            <td class="fw-semibold">{{ $article->title }}</td>
                            <td>
                                @if($article->status === 'approved')
                                    <span class="status-pill status-approved"><i class="bi bi-check-circle me-1"></i>Approved</span>
                                @elseif($article->status === 'rejected')
                                    <span class="status-pill status-rejected"><i class="bi bi-x-circle me-1"></i>Rejected</span>
                                @else
                                    <span class="status-pill status-pending"><i class="bi bi-clock me-1"></i>Pending</span>
                                @endif
                            </td>
                            <td><i class="bi bi-calendar3 me-2 text-primary"></i>{{ $article->created_at->format('d M Y') }}</td>
                            <td>
                                <a href="{{ route('user.articles.show', $article) }}" class="btn btn-sm view-btn">
                                    <i class="bi bi-eye me-1"></i>View
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        @if($articles->hasPages())
            <div class="p-3 d-flex justify-content-end">{{ $articles->links() }}</div>
        @endif
    @endif
</div>
@endsection
