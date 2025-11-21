<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Farm Dashboard</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=Manrope:wght@500;600;700;800&display=swap" rel="stylesheet">
    <style>
      * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
      }

      body {
        font-family: 'Manrope', sans-serif;
        background: #0f1419;
        color: #e8e6e3;
        line-height: 1.5;
        min-height: 100vh;
      }

      .sidebar {
        position: fixed;
        left: 0;
        top: 0;
        width: 240px;
        height: 100vh;
        background: #1a1f26;
        border-right: 1px solid #2d3748;
        padding: 2rem 0;
      }

      .logo {
        padding: 0 2rem 2rem;
        font-size: 1.2rem;
        font-weight: 800;
        color: #a8dadc;
        letter-spacing: -0.02em;
      }

      .nav-section {
        padding: 1rem 0;
      }

      .nav-label {
        padding: 0 2rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #718096;
        font-weight: 600;
        margin-bottom: 0.5rem;
      }

      .nav-item {
        padding: 0.75rem 2rem;
        color: #a0aec0;
        text-decoration: none;
        display: block;
        font-size: 0.9rem;
        font-weight: 500;
        transition: all 0.2s;
        border-left: 3px solid transparent;
      }

      .nav-item:hover {
        background: #2d3748;
        color: #e8e6e3;
        border-left-color: #a8dadc;
      }

      .nav-item.active {
        background: #2d3748;
        color: #a8dadc;
        border-left-color: #a8dadc;
      }

      .main-content {
        margin-left: 240px;
        padding: 2rem 3rem;
      }

      .header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 2.5rem;
      }

      .header h1 {
        font-size: 1.8rem;
        font-weight: 800;
        letter-spacing: -0.03em;
        color: #e8e6e3;
      }

      .header-meta {
        font-size: 0.9rem;
        color: #718096;
        font-family: 'IBM Plex Mono', monospace;
      }

      .metrics {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 1.25rem;
        margin-bottom: 2rem;
      }

      .metric {
        background: #1a1f26;
        border: 1px solid #2d3748;
        padding: 1.5rem;
        position: relative;
      }

      .metric-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 1rem;
      }

      .metric-label {
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #718096;
        font-weight: 600;
      }

      .metric-trend {
        font-size: 0.75rem;
        font-family: 'IBM Plex Mono', monospace;
        color: #48bb78;
      }

      .metric-trend.down {
        color: #f56565;
      }

      .metric-value {
        font-size: 2.2rem;
        font-weight: 800;
        color: #e8e6e3;
        letter-spacing: -0.03em;
        margin-bottom: 0.25rem;
      }

      .metric-detail {
        font-size: 0.85rem;
        color: #a0aec0;
      }

      .panels {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 1.25rem;
        margin-bottom: 1.25rem;
      }

      .panel {
        background: #1a1f26;
        border: 1px solid #2d3748;
      }

      .panel-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #2d3748;
        display: flex;
        justify-content: space-between;
        align-items: center;
      }

      .panel-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #e8e6e3;
        letter-spacing: -0.01em;
      }

      .panel-badge {
        font-size: 0.7rem;
        font-family: 'IBM Plex Mono', monospace;
        color: #718096;
        background: #2d3748;
        padding: 0.25rem 0.6rem;
        border-radius: 3px;
      }

      .panel-body {
        padding: 1.5rem;
      }

      .activity {
        padding: 1rem 0;
        border-bottom: 1px solid #2d3748;
      }

      .activity:last-child {
        border-bottom: none;
      }

      .activity-time {
        font-size: 0.75rem;
        font-family: 'IBM Plex Mono', monospace;
        color: #718096;
        margin-bottom: 0.4rem;
      }

      .activity-title {
        font-weight: 600;
        color: #e8e6e3;
        margin-bottom: 0.25rem;
      }

      .activity-meta {
        font-size: 0.85rem;
        color: #a0aec0;
      }

      .task {
        padding: 1rem;
        background: #0f1419;
        border: 1px solid #2d3748;
        margin-bottom: 0.75rem;
      }

      .task:last-child {
        margin-bottom: 0;
      }

      .task-header {
        display: flex;
        justify-content: space-between;
        margin-bottom: 0.5rem;
      }

      .task-title {
        font-weight: 600;
        color: #e8e6e3;
        font-size: 0.9rem;
      }

      .task-status {
        font-size: 0.7rem;
        font-family: 'IBM Plex Mono', monospace;
        padding: 0.2rem 0.5rem;
        border-radius: 3px;
        font-weight: 600;
      }

      .task-status.urgent {
        background: rgba(245, 101, 101, 0.15);
        color: #f56565;
        border: 1px solid rgba(245, 101, 101, 0.3);
      }

      .task-status.normal {
        background: rgba(168, 218, 220, 0.15);
        color: #a8dadc;
        border: 1px solid rgba(168, 218, 220, 0.3);
      }

      .task-meta {
        font-size: 0.8rem;
        color: #718096;
      }

      table {
        width: 100%;
        border-collapse: collapse;
      }

      th {
        text-align: left;
        padding: 1rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #718096;
        font-weight: 600;
        border-bottom: 1px solid #2d3748;
      }

      td {
        padding: 1rem;
        font-size: 0.9rem;
        border-bottom: 1px solid #2d3748;
        color: #a0aec0;
      }

      tr:last-child td {
        border-bottom: none;
      }

      tr:hover {
        background: rgba(45, 55, 72, 0.3);
      }

      .data-value {
        font-family: 'IBM Plex Mono', monospace;
        font-weight: 600;
        color: #e8e6e3;
      }

      .tag {
        font-size: 0.7rem;
        font-family: 'IBM Plex Mono', monospace;
        padding: 0.25rem 0.6rem;
        border-radius: 3px;
        font-weight: 600;
        background: rgba(168, 218, 220, 0.15);
        color: #a8dadc;
        border: 1px solid rgba(168, 218, 220, 0.3);
      }

      .weather-compact {
        display: flex;
        gap: 1.5rem;
        padding: 1.5rem;
      }

      .weather-item {
        flex: 1;
        text-align: center;
        padding: 1.25rem;
        background: #0f1419;
        border: 1px solid #2d3748;
      }

      .weather-day {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #718096;
        font-weight: 600;
        margin-bottom: 0.75rem;
      }

      .weather-temp {
        font-size: 2rem;
        font-weight: 800;
        color: #e8e6e3;
        letter-spacing: -0.03em;
        margin: 0.5rem 0;
      }

      .weather-desc {
        font-size: 0.8rem;
        color: #a0aec0;
      }

      @media (max-width: 1200px) {
        .sidebar {
          display: none;
        }

        .main-content {
          margin-left: 0;
        }

        .metrics {
          grid-template-columns: repeat(2, 1fr);
        }

        .panels {
          grid-template-columns: 1fr;
        }
      }
    </style>
  </head>
  <body>

    <div class="sidebar">
      <div class="logo">AGRO</div>

      <div class="nav-section">
        <div class="nav-label">Main</div>
        <a href="/" class="nav-item active">Overview</a>
        <a href="/fields" class="nav-item">Fields</a>
       <a href="/livestock" class="nav-item">Livestock</a>
        <a href="/farmers" class="nav-item">Farmers</a>
      </div>

      <div class="nav-section">
        <div class="nav-label">System</div>
        <a href="/users" class="nav-item">Users</a>
        <form action="{{ route('logout') }}" method="POST" style="display: inline;">
          @csrf
          <button type="submit" class="nav-item" style="width: 100%; text-align: left; background: none; border: none; cursor: pointer; font-family: 'Manrope', sans-serif;">Logout</button>
        </form>
      </div>
    </div>

    <div class="main-content">

      <div class="header">
        <div>
          <h1>Dashboard</h1>
        </div>
      </div>

      <div class="metrics">
        <div class="metric">
          <div class="metric-header">
            <div class="metric-label">Livestock</div>
          </div>
          <div class="metric-value">{{ $livestockCount }}</div>
          <div class="metric-detail">Total animals</div>
        </div>

        <div class="metric">
          <div class="metric-header">
            <div class="metric-label">Users</div>
          </div>
          <div class="metric-value">{{ $usersCount }}</div>
          <div class="metric-detail">System users</div>
        </div>

        <div class="metric">
          <div class="metric-header">
            <div class="metric-label">Farmers</div>
          </div>
          <div class="metric-value">{{ $farmersCount }}</div>
          <div class="metric-detail">Registered farmers</div>
        </div>

        <div class="metric">
          <div class="metric-header">
            <div class="metric-label">Fields</div>
          </div>
          <div class="metric-value">{{ $fieldsCount }}</div>
          <div class="metric-detail">Total fields</div>
        </div>
      </div>

      <div class="panel" style="margin-bottom: 1.25rem;">
        <div class="panel-header">
          <div class="panel-title">Current Conditions</div>
          
        </div>
        <div class="weather-compact">
          <div class="weather-item">
            <div class="weather-day">Today</div>
            <div class="weather-temp">24°</div>
            <div class="weather-desc">Clear, NW 12km/h</div>
          </div>
          <div class="weather-item">
            <div class="weather-day">Tomorrow</div>
            <div class="weather-temp">21°</div>
            <div class="weather-desc">Cloudy, W 8km/h</div>
          </div>
          <div class="weather-item">
            <div class="weather-day">Friday</div>
            <div class="weather-temp">18°</div>
            <div class="weather-desc">Rain, SW 15km/h</div>
          </div>
        </div>
      </div>

      

      

    </div>

  </body>
</html>
