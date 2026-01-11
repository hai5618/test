<?php

$stats = [
    ['label' => '本月收入', 'value' => '¥126,800', 'delta' => '+18% MoM'],
    ['label' => '活跃用户', 'value' => '14,230', 'delta' => '+6.2% WoW'],
    ['label' => '支持工单', 'value' => '58', 'delta' => '处理中 12'],
];

$tasks = [
    ['title' => '优化仪表盘加载速度', 'status' => '进行中', 'owner' => '产品'],
    ['title' => '对接支付回调', 'status' => '待开始', 'owner' => '后端'],
    ['title' => '更新 Vuexy 组件版本', 'status' => '测试中', 'owner' => '前端'],
    ['title' => '梳理合规文档与隐私策略', 'status' => '阻塞', 'owner' => '法务'],
];

$notifications = [
    ['time' => '5 分钟前', 'message' => '新增 3 条工单分配至你'],
    ['time' => '1 小时前', 'message' => '今晚 20:00 发布维护窗口'],
    ['time' => '昨天', 'message' => '市场部上传了新的素材'],
];

$revenueBreakdown = [
    ['label' => 'SaaS 订阅', 'value' => '¥72,300', 'ratio' => 62],
    ['label' => '一次性服务', 'value' => '¥28,400', 'ratio' => 24],
    ['label' => '增值插件', 'value' => '¥16,100', 'ratio' => 14],
];

$channels = [
    ['name' => '官网', 'visits' => '23,500', 'conversion' => '4.6%', 'trend' => '+1.2%'],
    ['name' => '广告投放', 'visits' => '12,940', 'conversion' => '3.1%', 'trend' => '-0.4%'],
    ['name' => '合作渠道', 'visits' => '7,320', 'conversion' => '5.4%', 'trend' => '+0.9%'],
    ['name' => '线下活动', 'visits' => '2,140', 'conversion' => '2.6%', 'trend' => '+0.3%'],
];

$timeline = [
    ['time' => '09:15', 'title' => 'DevOps 部署了 v2.3.1', 'detail' => '包含安全补丁与 API 性能优化'],
    ['time' => '10:20', 'title' => '客服处理完成 18 条工单', 'detail' => '平均首次响应 6 分钟'],
    ['time' => '11:45', 'title' => 'BI 同步了昨日渠道漏斗', 'detail' => '官网渠道转化提升 0.6%'],
    ['time' => '13:00', 'title' => 'PM 审核上线需求池', 'detail' => '新增 4 个迭代候选项'],
];

$roadmap = [
    ['name' => '客服机器人 2.0', 'owner' => '产品 / 算法', 'progress' => 68, 'release' => '4 月 18 日', 'status' => '开发中'],
    ['name' => '支付风控联调', 'owner' => '后端 / 风控', 'progress' => 82, 'release' => '4 月 12 日', 'status' => '候选发布'],
    ['name' => '移动端体验优化', 'owner' => '前端 / 设计', 'progress' => 44, 'release' => '4 月 26 日', 'status' => '评审中'],
];

$environments = [
    ['name' => '生产环境', 'status' => '正常', 'detail' => 'SLA 99.95%，延迟 110ms'],
    ['name' => '预发布', 'status' => '观察', 'detail' => '灰度发布中，日志监控已开启'],
    ['name' => '测试环境', 'status' => '正常', 'detail' => '本周重置完成，可用于回归'],
];

$teamLoads = [
    ['team' => '前端', 'load' => 72, 'trend' => '+8%'],
    ['team' => '后端', 'load' => 64, 'trend' => '+3%'],
    ['team' => '移动 / 小程序', 'load' => 51, 'trend' => '+1%'],
    ['team' => '测试', 'load' => 47, 'trend' => '-2%'],
];

?>
