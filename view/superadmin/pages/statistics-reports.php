<?php
require_once '../../../backend/sessions/session.php';
requireAdmin();
include "../layouts/head.php"; ?>

<?php include "../layouts/navbar.php"; ?>

<?php include "../layouts/sidebar.php"; ?>

        <main class="dashboard-main">
            <div class="admin-content">
                <div class="admin-page-header">
                    <h1 class="admin-page-title">Statistics & Reports</h1>
                    <div class="admin-page-actions">
                        <select class="admin-select" id="periodSelect" onchange="loadStatistics()">
                            <option value="7">Last 7 days</option>
                            <option value="30" selected>Last 30 days</option>
                            <option value="90">Last 90 days</option>
                            <option value="365">Last year</option>
                        </select>
                        <button class="admin-btn-secondary" onclick="exportReport()">
                            <i class="bi bi-download"></i>
                            Export Report
                        </button>
                    </div>
                </div>

                <!-- Stats Overview -->
                <div class="admin-stats-grid">
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #3b82f6;">
                            <i class="bi bi-people"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="totalUsers">0</div>
                            <div class="stat-label">Total Users</div>
                            <div class="stat-change" id="userGrowth">Loading...</div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #10b981;">
                            <i class="bi bi-journal-text"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="totalSets">0</div>
                            <div class="stat-label">Study Sets</div>
                            <div class="stat-change" id="setsGrowth">Loading...</div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #f59e0b;">
                            <i class="bi bi-activity"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="activeSessions">0</div>
                            <div class="stat-label">Active Sessions</div>
                            <div class="stat-change" id="sessionsGrowth">Loading...</div>
                        </div>
                    </div>
                    <div class="admin-stat-card">
                        <div class="stat-icon" style="background: #8b5cf6;">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <div class="stat-content">
                            <div class="stat-value" id="retentionPercentage">0%</div>
                            <div class="stat-label">User Retention</div>
                            <div class="stat-change" id="retentionChange">Loading...</div>
                        </div>
                    </div>
                </div>

                <!-- Charts Section -->
                <div class="admin-section">
                    <h2 class="admin-section-title">User Growth</h2>
                    <div class="admin-chart-container">
                        <div class="fake-line-chart" id="userGrowthChart">
                            <svg viewBox="0 0 800 300" style="width: 100%; height: 300px;" id="userGrowthSvg">
                                <!-- Chart will be rendered here -->
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <h2 class="admin-section-title">Study Set Activity</h2>
                    <div class="admin-chart-container">
                        <div class="fake-bar-chart" id="setActivityChart">
                            <svg viewBox="0 0 800 300" style="width: 100%; height: 300px;" id="setActivitySvg">
                                <!-- Chart will be rendered here -->
                            </svg>
                        </div>
                    </div>
                </div>

                <div class="admin-section">
                    <h2 class="admin-section-title">Revenue Overview</h2>
                    <div class="admin-chart-container">
                        <div class="fake-pie-chart">
                            <svg viewBox="0 0 400 300" style="width: 100%; height: 300px;">
                                <!-- Pie slices -->
                                <path d="M 200,150 L 200,50 A 100,100 0 0,1 280,80 Z" fill="#3b82f6"/>
                                <path d="M 280,80 A 100,100 0 0,1 350,150 Z" fill="#10b981"/>
                                <path d="M 350,150 A 100,100 0 0,1 280,220 Z" fill="#f59e0b"/>
                                <path d="M 280,220 A 100,100 0 0,1 200,250 Z" fill="#8b5cf6"/>
                                <path d="M 200,250 A 100,100 0 0,1 200,150 Z" fill="#ec4899"/>
                                <!-- Labels -->
                                <text x="200" y="30" fill="#ffffff" font-size="12" text-anchor="middle" font-weight="600">35%</text>
                                <text x="320" y="100" fill="#ffffff" font-size="12" text-anchor="middle" font-weight="600">25%</text>
                                <text x="320" y="200" fill="#ffffff" font-size="12" text-anchor="middle" font-weight="600">20%</text>
                                <text x="200" y="280" fill="#ffffff" font-size="12" text-anchor="middle" font-weight="600">12%</text>
                                <text x="80" y="200" fill="#ffffff" font-size="12" text-anchor="middle" font-weight="600">8%</text>
                                <!-- Legend -->
                                <circle cx="50" cy="50" r="8" fill="#3b82f6"/>
                                <text x="65" y="55" fill="#ffffff" font-size="12">Premium Subscriptions</text>
                                <circle cx="50" cy="75" r="8" fill="#10b981"/>
                                <text x="65" y="80" fill="#ffffff" font-size="12">Study Set Purchases</text>
                                <circle cx="200" cy="50" r="8" fill="#f59e0b"/>
                                <text x="215" y="55" fill="#ffffff" font-size="12">Ad Revenue</text>
                                <circle cx="200" cy="75" r="8" fill="#8b5cf6"/>
                                <text x="215" y="80" fill="#ffffff" font-size="12">Enterprise Plans</text>
                                <circle cx="200" cy="100" r="8" fill="#ec4899"/>
                                <text x="215" y="105" fill="#ffffff" font-size="12">Other</text>
                            </svg>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

   <?php include "../layouts/script.php"; ?>

<script>
let currentStats = null;
let currentCharts = null;

// Load statistics on page load
document.addEventListener('DOMContentLoaded', function() {
    loadStatistics();
});

// Load statistics from backend
async function loadStatistics() {
    const period = document.getElementById('periodSelect').value;
    
    try {
        const response = await fetch(`/quizyall/backend/statistics/get_statistics.php?period=${period}`);
        const data = await response.json();
        
        if (data.success) {
            currentStats = data.stats;
            currentCharts = data.charts;
            
            // Update stat cards
            updateStatCards(data.stats);
            
            // Update charts
            renderUserGrowthChart(data.charts.user_growth);
            renderSetActivityChart(data.charts.set_activity);
        } else {
            console.error('Error loading statistics:', data.message);
            alert('Error loading statistics: ' + data.message);
        }
    } catch (error) {
        console.error('Error loading statistics:', error);
        alert('Error loading statistics. Please try again.');
    }
}

// Update stat cards with real data
function updateStatCards(stats) {
    // Format numbers with commas
    document.getElementById('totalUsers').textContent = formatNumber(stats.total_users);
    document.getElementById('totalSets').textContent = formatNumber(stats.total_sets);
    document.getElementById('activeSessions').textContent = formatNumber(stats.active_sessions);
    document.getElementById('retentionPercentage').textContent = stats.retention_percentage.toFixed(1) + '%';
    
    // Update growth indicators
    updateGrowthIndicator('userGrowth', stats.user_growth, 'users');
    updateGrowthIndicator('setsGrowth', stats.sets_growth, 'sets');
    updateGrowthIndicator('sessionsGrowth', stats.sessions_growth, 'sessions');
    
    // Retention change (simplified)
    const retentionChange = document.getElementById('retentionChange');
    retentionChange.textContent = 'Based on active users';
    retentionChange.className = 'stat-change';
}

// Update growth indicator
function updateGrowthIndicator(elementId, growth, type) {
    const element = document.getElementById(elementId);
    const periodText = document.getElementById('periodSelect').value === '7' ? 'week' : 
                      document.getElementById('periodSelect').value === '30' ? 'month' :
                      document.getElementById('periodSelect').value === '90' ? 'quarter' : 'year';
    
    if (growth > 0) {
        element.textContent = `+${growth}% from last ${periodText}`;
        element.className = 'stat-change positive';
    } else if (growth < 0) {
        element.textContent = `${growth}% from last ${periodText}`;
        element.className = 'stat-change negative';
    } else {
        element.textContent = `No change from last ${periodText}`;
        element.className = 'stat-change';
    }
}

// Format number with commas
function formatNumber(num) {
    return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

// Render user growth line chart
function renderUserGrowthChart(chartData) {
    const svg = document.getElementById('userGrowthSvg');
    svg.innerHTML = '';
    
    const labels = chartData.labels || [];
    const data = chartData.data || [];
    
    if (data.length === 0) {
        svg.innerHTML = '<text x="400" y="150" fill="#9ca3af" font-size="16" text-anchor="middle">No data available</text>';
        return;
    }
    
    const maxValue = Math.max(...data, 1);
    const chartWidth = 700;
    const chartHeight = 200;
    const chartX = 50;
    const chartY = 50;
    const barWidth = chartWidth / labels.length;
    const padding = 20;
    
    // Draw grid lines
    svg.innerHTML += `<line x1="${chartX}" y1="${chartY}" x2="${chartX}" y2="${chartY + chartHeight}" stroke="#586380" stroke-width="2"/>`;
    svg.innerHTML += `<line x1="${chartX}" y1="${chartY + chartHeight}" x2="${chartX + chartWidth}" y2="${chartY + chartHeight}" stroke="#586380" stroke-width="2"/>`;
    
    // Draw horizontal grid lines
    for (let i = 1; i <= 3; i++) {
        const y = chartY + (chartHeight / 4) * i;
        svg.innerHTML += `<line x1="${chartX}" y1="${y}" x2="${chartX + chartWidth}" y2="${y}" stroke="#586380" stroke-width="1" stroke-dasharray="5,5" opacity="0.3"/>`;
    }
    
    // Calculate points for line
    const points = [];
    for (let i = 0; i < data.length; i++) {
        const x = chartX + (i * barWidth) + (barWidth / 2);
        const y = chartY + chartHeight - (data[i] / maxValue) * chartHeight;
        points.push(`${x},${y}`);
    }
    
    // Draw line
    if (points.length > 1) {
        svg.innerHTML += `<polyline points="${points.join(' ')}" fill="none" stroke="#3b82f6" stroke-width="3"/>`;
    }
    
    // Draw data points
    for (let i = 0; i < data.length; i++) {
        const x = chartX + (i * barWidth) + (barWidth / 2);
        const y = chartY + chartHeight - (data[i] / maxValue) * chartHeight;
        svg.innerHTML += `<circle cx="${x}" cy="${y}" r="5" fill="#3b82f6"/>`;
    }
    
    // Draw labels
    for (let i = 0; i < labels.length; i++) {
        const x = chartX + (i * barWidth) + (barWidth / 2);
        svg.innerHTML += `<text x="${x}" y="${chartY + chartHeight + 20}" fill="#9ca3af" font-size="12" text-anchor="middle">${labels[i]}</text>`;
    }
    
    // Draw Y-axis labels
    const yLabels = [0, Math.ceil(maxValue * 0.25), Math.ceil(maxValue * 0.5), Math.ceil(maxValue * 0.75), Math.ceil(maxValue)];
    for (let i = 0; i < 5; i++) {
        const value = yLabels[i];
        const y = chartY + chartHeight - (i * chartHeight / 4);
        const label = value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value;
        svg.innerHTML += `<text x="${chartX - 10}" y="${y + 4}" fill="#9ca3af" font-size="11" text-anchor="end">${label}</text>`;
    }
}

// Render set activity bar chart
function renderSetActivityChart(chartData) {
    const svg = document.getElementById('setActivitySvg');
    svg.innerHTML = '';
    
    const labels = chartData.labels || [];
    const data = chartData.data || [];
    
    if (data.length === 0) {
        svg.innerHTML = '<text x="400" y="150" fill="#9ca3af" font-size="16" text-anchor="middle">No data available</text>';
        return;
    }
    
    const maxValue = Math.max(...data, 1);
    const chartWidth = 700;
    const chartHeight = 200;
    const chartX = 50;
    const chartY = 50;
    const barWidth = (chartWidth / labels.length) * 0.7;
    const barSpacing = (chartWidth / labels.length) * 0.3;
    
    // Draw grid lines
    svg.innerHTML += `<line x1="${chartX}" y1="${chartY}" x2="${chartX}" y2="${chartY + chartHeight}" stroke="#586380" stroke-width="2"/>`;
    svg.innerHTML += `<line x1="${chartX}" y1="${chartY + chartHeight}" x2="${chartX + chartWidth}" y2="${chartY + chartHeight}" stroke="#586380" stroke-width="2"/>`;
    
    // Draw horizontal grid lines
    for (let i = 1; i <= 3; i++) {
        const y = chartY + (chartHeight / 4) * i;
        svg.innerHTML += `<line x1="${chartX}" y1="${y}" x2="${chartX + chartWidth}" y2="${y}" stroke="#586380" stroke-width="1" stroke-dasharray="5,5" opacity="0.3"/>`;
    }
    
    // Draw bars
    for (let i = 0; i < data.length; i++) {
        const barHeight = (data[i] / maxValue) * chartHeight;
        const x = chartX + (i * (barWidth + barSpacing)) + (barSpacing / 2);
        const y = chartY + chartHeight - barHeight;
        
        svg.innerHTML += `<rect x="${x}" y="${y}" width="${barWidth}" height="${barHeight}" fill="#10b981" rx="4"/>`;
    }
    
    // Draw labels
    for (let i = 0; i < labels.length; i++) {
        const x = chartX + (i * (barWidth + barSpacing)) + (barSpacing / 2) + (barWidth / 2);
        svg.innerHTML += `<text x="${x}" y="${chartY + chartHeight + 20}" fill="#9ca3af" font-size="12" text-anchor="middle">${labels[i]}</text>`;
    }
    
    // Draw Y-axis labels
    const yLabels = [0, Math.ceil(maxValue * 0.25), Math.ceil(maxValue * 0.5), Math.ceil(maxValue * 0.75), Math.ceil(maxValue)];
    for (let i = 0; i < 5; i++) {
        const value = yLabels[i];
        const y = chartY + chartHeight - (i * chartHeight / 4);
        const label = value >= 1000 ? (value / 1000).toFixed(1) + 'K' : value;
        svg.innerHTML += `<text x="${chartX - 10}" y="${y + 4}" fill="#9ca3af" font-size="11" text-anchor="end">${label}</text>`;
    }
}

// Export report (placeholder)
function exportReport() {
    alert('Export functionality will be implemented soon.');
}
</script>
