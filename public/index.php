<?php
require __DIR__ . '/../src/data.php';

$statusColors = [
    '进行中' => 'badge-soft-info',
    '待开始' => 'badge-soft-secondary',
    '测试中' => 'badge-soft-primary',
    '阻塞' => 'badge-soft-danger',
    '开发中' => 'badge-soft-info',
    '候选发布' => 'badge-soft-success',
    '评审中' => 'badge-soft-warning',
];
?>
<!doctype html>
<html lang="zh-Hans">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Vuexy Admin + PHP 示例</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {font-family: 'Inter', system-ui, -apple-system, sans-serif; background: #f8f7fa;}
        .sidebar {width: 240px; background: #111827; min-height: 100vh; color: #fff;}
        .sidebar a {color: #cbd5e1; text-decoration: none; display: block; padding: .75rem 1rem; border-radius: .5rem;}
        .sidebar a:hover, .sidebar a.active {background: rgba(255,255,255,.06); color: #fff;}
        .content {margin-left: 260px; padding: 2rem;}
        .navbar-brand {color: #111827; font-weight: 700;}
        .stat-card {border: 0; box-shadow: 0 10px 30px rgba(15,23,42,0.07);} 
        .badge-soft-success {background: rgba(34,197,94,.15); color: #16a34a;}
        .badge-soft-warning {background: rgba(250,204,21,.15); color: #ca8a04;}
        .badge-soft-info {background: rgba(59,130,246,.15); color: #2563eb;}
        .badge-soft-primary {background: rgba(99,102,241,.15); color: #4f46e5;}
        .badge-soft-secondary {background: rgba(148,163,184,.2); color: #475569;}
        .badge-soft-danger {background: rgba(248,113,113,.18); color: #dc2626;}
        .card {border: 0; box-shadow: 0 8px 24px rgba(15,23,42,0.06);}
        .timeline-dot {width: 10px; height: 10px; border-radius: 50%; background: #6366f1; display: inline-block; margin-right: .75rem;}
        .list-dot {width: 10px; height: 10px; border-radius: 50%; background: #22c55e; display: inline-block; margin-right: .75rem;}
        .list-dot.warning {background: #eab308;}
        .list-dot.danger {background: #ef4444;}
    </style>
</head>
<body>
    <div class="d-flex">
        <aside class="sidebar p-3 position-fixed">
            <div class="d-flex align-items-center mb-4">
                <div class="bg-primary rounded-3 d-flex align-items-center justify-content-center" style="width:40px;height:40px;">
                    <span class="fw-bold">V</span>
                </div>
                <div class="ms-3">
                    <div class="fw-bold">Vuexy</div>
                    <small class="text-secondary">PHP Demo</small>
                </div>
            </div>
            <nav>
                <a class="active" href="#">仪表盘</a>
                <a href="#">工单</a>
                <a href="#">产品</a>
                <a href="#">系统设置</a>
            </nav>
        </aside>

        <main class="content flex-grow-1">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">管理后台总览</h1>
                    <p class="text-secondary mb-0">使用 Vuexy UI 风格 + PHP 渲染的数据面板示例。</p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0"><span class="text-secondary">🔍</span></span>
                        <input type="search" class="form-control border-start-0" placeholder="搜索任务、工单、用户">
                    </div>
                    <button class="btn btn-primary">新建</button>
                    <div class="d-flex align-items-center">
                        <img src="https://i.pravatar.cc/40?img=12" class="rounded-circle" alt="avatar">
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-4">
                <?php foreach ($stats as $stat): ?>
                <div class="col-md-4">
                    <div class="card stat-card">
                        <div class="card-body">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <p class="text-secondary mb-1"><?= htmlspecialchars($stat['label']) ?></p>
                                    <h4 class="mb-0"><?= htmlspecialchars($stat['value']) ?></h4>
                                </div>
                                <span class="badge rounded-pill badge-soft-success"><?= htmlspecialchars($stat['delta']) ?></span>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>

            <div class="row g-3 mb-4">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">快速操作</h5>
                            <small class="text-secondary">常用入口</small>
                        </div>
                        <div class="card-body">
                            <div class="d-flex flex-wrap gap-2 mb-3">
                                <button class="btn btn-primary">创建新工单</button>
                                <button class="btn btn-outline-primary">导出周报</button>
                                <button class="btn btn-outline-secondary">邀请新成员</button>
                                <button class="btn btn-outline-secondary">添加数据看板</button>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100 bg-light">
                                        <div class="fw-semibold mb-2">快速排期</div>
                                        <p class="text-secondary small mb-2">将需求加入迭代、绑定负责人与预估，方便后续分配。</p>
                                        <span class="badge rounded-pill badge-soft-info">迭代计划</span>
                                        <span class="badge rounded-pill badge-soft-primary">需求池</span>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="border rounded-3 p-3 h-100 bg-light">
                                        <div class="fw-semibold mb-2">统一资产</div>
                                        <p class="text-secondary small mb-2">上传设计稿、接口文档、SLA 说明，保持信息同步可追踪。</p>
                                        <span class="badge rounded-pill badge-soft-success">设计</span>
                                        <span class="badge rounded-pill badge-soft-warning">API 文档</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">团队负载</h5>
                            <span class="badge rounded-pill badge-soft-success">本周</span>
                        </div>
                        <div class="card-body">
                            <?php foreach ($teamLoads as $load): ?>
                                <div class="d-flex justify-content-between align-items-center mb-1">
                                    <div class="fw-semibold"><?= htmlspecialchars($load['team']) ?></div>
                                    <div class="text-secondary small">负载 <?= htmlspecialchars($load['load']) ?>%</div>
                                </div>
                                <div class="progress mb-2" style="height: 6px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= htmlspecialchars($load['load']) ?>%" aria-valuenow="<?= htmlspecialchars($load['load']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <div class="text-secondary small mb-3">趋势 <?= htmlspecialchars($load['trend']) ?></div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-lg-7">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">团队任务</h5>
                            <span class="badge rounded-pill badge-soft-info">Sprint-24</span>
                        </div>
                        <div class="card-body">
                            <ul class="list-group list-group-flush">
                                <?php foreach ($tasks as $task): ?>
                                <li class="list-group-item d-flex justify-content-between align-items-center">
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($task['title']) ?></div>
                                        <small class="text-secondary">负责人：<?= htmlspecialchars($task['owner']) ?></small>
                                    </div>
                                    <?php $class = $statusColors[$task['status']] ?? 'badge-soft-secondary'; ?>
                                    <span class="badge rounded-pill <?= htmlspecialchars($class) ?>"><?= htmlspecialchars($task['status']) ?></span>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="col-lg-5">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">提醒</h5>
                            <button class="btn btn-sm btn-outline-secondary">全部标为已读</button>
                        </div>
                        <div class="card-body">
                            <div class="list-group list-group-flush">
                                <?php foreach ($notifications as $item): ?>
                                <div class="list-group-item d-flex align-items-start">
                                    <span class="badge rounded-pill bg-primary me-3">•</span>
                                    <div>
                                        <div class="fw-semibold"><?= htmlspecialchars($item['message']) ?></div>
                                        <small class="text-secondary"><?= htmlspecialchars($item['time']) ?></small>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3 mb-3">
                <div class="col-lg-8">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">发布与路线图</h5>
                            <span class="badge rounded-pill badge-soft-info">交付跟踪</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr class="text-secondary small">
                                            <th>项目 / 模块</th>
                                            <th>负责人</th>
                                            <th class="text-end">进度</th>
                                            <th class="text-end">目标发布日期</th>
                                            <th class="text-end">状态</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($roadmap as $item): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= htmlspecialchars($item['name']) ?></td>
                                            <td><?= htmlspecialchars($item['owner']) ?></td>
                                            <td class="text-end" style="min-width: 150px;">
                                                <div class="progress" style="height: 6px;">
                                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= htmlspecialchars($item['progress']) ?>%" aria-valuenow="<?= htmlspecialchars($item['progress']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                                </div>
                                                <small class="text-secondary">完成 <?= htmlspecialchars($item['progress']) ?>%</small>
                                            </td>
                                            <td class="text-end"><?= htmlspecialchars($item['release']) ?></td>
                                            <?php $badgeClass = $statusColors[$item['status']] ?? 'badge-soft-secondary'; ?>
                                            <td class="text-end"><span class="badge rounded-pill <?= htmlspecialchars($badgeClass) ?>"><?= htmlspecialchars($item['status']) ?></span></td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">环境状态</h5>
                            <span class="badge rounded-pill badge-soft-warning">巡检</span>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($environments as $env): ?>
                                    <?php
                                        $dotClass = 'list-dot';
                                        if ($env['status'] === '观察') {
                                            $dotClass .= ' warning';
                                        } elseif ($env['status'] === '异常') {
                                            $dotClass .= ' danger';
                                        }
                                    ?>
                                    <li class="d-flex align-items-start mb-3">
                                        <span class="<?= htmlspecialchars($dotClass) ?> mt-1"></span>
                                        <div>
                                            <div class="d-flex align-items-center gap-2">
                                                <span class="fw-semibold"><?= htmlspecialchars($env['name']) ?></span>
                                                <span class="badge rounded-pill badge-soft-secondary"><?= htmlspecialchars($env['status']) ?></span>
                                            </div>
                                            <small class="text-secondary"><?= htmlspecialchars($env['detail']) ?></small>
                                        </div>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row g-3">
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">收入构成</h5>
                            <span class="badge rounded-pill badge-soft-primary">本月</span>
                        </div>
                        <div class="card-body">
                            <?php foreach ($revenueBreakdown as $item): ?>
                                <div class="d-flex justify-content-between mb-1">
                                    <span class="fw-semibold"><?= htmlspecialchars($item['label']) ?></span>
                                    <span class="text-secondary"><?= htmlspecialchars($item['value']) ?></span>
                                </div>
                                <div class="progress mb-3" style="height: 8px;">
                                    <div class="progress-bar bg-primary" role="progressbar" style="width: <?= htmlspecialchars($item['ratio']) ?>%" aria-valuenow="<?= htmlspecialchars($item['ratio']) ?>" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">渠道表现</h5>
                            <span class="badge rounded-pill badge-soft-success">实时</span>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table align-middle mb-0">
                                    <thead>
                                        <tr class="text-secondary small">
                                            <th>渠道</th>
                                            <th class="text-end">访问</th>
                                            <th class="text-end">转化</th>
                                            <th class="text-end">趋势</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php foreach ($channels as $channel): ?>
                                        <tr>
                                            <td class="fw-semibold"><?= htmlspecialchars($channel['name']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($channel['visits']) ?></td>
                                            <td class="text-end"><?= htmlspecialchars($channel['conversion']) ?></td>
                                            <?php $trendPositive = strpos($channel['trend'], '+') === 0; ?>
                                            <td class="text-end <?= $trendPositive ? 'text-success' : 'text-danger' ?>">
                                                <?= htmlspecialchars($channel['trend']) ?>
                                            </td>
                                        </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card h-100">
                        <div class="card-header border-0 bg-white d-flex justify-content-between align-items-center">
                            <h5 class="mb-0">团队动态</h5>
                            <span class="badge rounded-pill badge-soft-secondary">今日</span>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled mb-0">
                                <?php foreach ($timeline as $event): ?>
                                <li class="mb-3 d-flex">
                                    <span class="timeline-dot flex-shrink-0"></span>
                                    <div>
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="text-secondary small"><?= htmlspecialchars($event['time']) ?></span>
                                            <span class="fw-semibold"><?= htmlspecialchars($event['title']) ?></span>
                                        </div>
                                        <small class="text-secondary d-block mt-1"><?= htmlspecialchars($event['detail']) ?></small>
                                    </div>
                                </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
