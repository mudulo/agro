<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Livestock Management</title>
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

      .btn {
        padding: 0.75rem 1.5rem;
        font-size: 0.9rem;
        font-weight: 600;
        border: none;
        cursor: pointer;
        text-decoration: none;
        display: inline-block;
        transition: all 0.2s;
      }

      .btn-primary {
        background: #a8dadc;
        color: #0f1419;
      }

      .btn-primary:hover {
        background: #8fc4c7;
      }

      .btn-danger {
        background: #f56565;
        color: #fff;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
      }

      .btn-danger:hover {
        background: #e53e3e;
      }

      .btn-secondary {
        background: #2d3748;
        color: #a0aec0;
        padding: 0.5rem 1rem;
        font-size: 0.8rem;
      }

      .btn-secondary:hover {
        background: #4a5568;
        color: #e8e6e3;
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

      .panel-body {
        padding: 0;
      }

      table {
        width: 100%;
        border-collapse: collapse;
      }

      th {
        text-align: left;
        padding: 1rem 1.5rem;
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 1.2px;
        color: #718096;
        font-weight: 600;
        border-bottom: 1px solid #2d3748;
        background: #0f1419;
      }

      td {
        padding: 1.25rem 1.5rem;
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

      .livestock-type {
        font-weight: 600;
        color: #e8e6e3;
      }

      .livestock-data {
        font-family: 'IBM Plex Mono', monospace;
        font-size: 0.85rem;
        color: #718096;
      }

      .status-badge {
        font-size: 0.7rem;
        font-family: 'IBM Plex Mono', monospace;
        padding: 0.25rem 0.6rem;
        border-radius: 3px;
        font-weight: 600;
        display: inline-block;
      }

      .status-active {
        background: rgba(72, 187, 120, 0.15);
        color: #48bb78;
        border: 1px solid rgba(72, 187, 120, 0.3);
      }

      .status-sold {
        background: rgba(168, 218, 220, 0.15);
        color: #a8dadc;
        border: 1px solid rgba(168, 218, 220, 0.3);
      }

      .status-deceased {
        background: rgba(245, 101, 101, 0.15);
        color: #f56565;
        border: 1px solid rgba(245, 101, 101, 0.3);
      }

      .health-healthy {
        background: rgba(72, 187, 120, 0.15);
        color: #48bb78;
        border: 1px solid rgba(72, 187, 120, 0.3);
      }

      .health-sick, .health-injured, .health-quarantine {
        background: rgba(245, 101, 101, 0.15);
        color: #f56565;
        border: 1px solid rgba(245, 101, 101, 0.3);
      }

      .actions {
        display: flex;
        gap: 0.5rem;
      }

      .alert {
        padding: 1rem 1.5rem;
        margin-bottom: 1.5rem;
        border-radius: 4px;
        background: rgba(72, 187, 120, 0.15);
        border: 1px solid rgba(72, 187, 120, 0.3);
        color: #48bb78;
      }

      .pagination {
        display: flex;
        gap: 0.5rem;
        margin-top: 1.5rem;
        align-items: center;
      }

      .pagination a,
      .pagination span {
        padding: 0.5rem 1rem;
        background: #2d3748;
        color: #a0aec0;
        text-decoration: none;
        font-size: 0.85rem;
        border: 1px solid #2d3748;
      }

      .pagination a:hover {
        background: #4a5568;
        color: #e8e6e3;
      }

      .pagination .active {
        background: #a8dadc;
        color: #0f1419;
        border-color: #a8dadc;
      }

      @media (max-width: 1200px) {
        .sidebar {
          display: none;
        }

        .main-content {
          margin-left: 0;
        }
      }
    </style>
  </head>
  <body>

    <div class="sidebar">
      <div class="logo">AGRO</div>

      <div class="nav-section">
        <div class="nav-label">Main</div>
        <a href="/" class="nav-item">Overview</a>
        <a href="/fields" class="nav-item">Fields</a>
        <a href="/livestock" class="nav-item active">Livestock</a>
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
          <h1>Livestock Management</h1>
        </div>
        <a href="{{ route('livestock.create') }}" class="btn btn-primary">+ New Livestock</a>
      </div>

      @if(session('success'))
        <div class="alert">
          {{ session('success') }}
        </div>
      @endif

      <div class="panel">
        <div class="panel-header">
          <div class="panel-title">All Livestock</div>
        </div>
        <div class="panel-body">
          <table>
            <thead>
              <tr>
                <th>Type</th>
                <th>Tag #</th>
                <th>Breed</th>
                <th>Age</th>
                <th>Weight</th>
                <th>Health</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              @forelse($livestock as $animal)
                <tr>
                  <td class="livestock-type">{{ $animal->type }}</td>
                  <td class="livestock-data">{{ $animal->tag_number ?? 'N/A' }}</td>
                  <td>{{ $animal->breed ?? 'N/A' }}</td>
                  <td>{{ $animal->age ?? 'N/A' }}</td>
                  <td class="livestock-data">{{ $animal->weight ? number_format($animal->weight, 2) . ' kg' : 'N/A' }}</td>
                  <td>
                    <span class="status-badge health-{{ $animal->health_status }}">{{ strtoupper($animal->health_status) }}</span>
                  </td>
                  <td>
                    <span class="status-badge status-{{ $animal->status }}">{{ strtoupper($animal->status) }}</span>
                  </td>
                  <td>
                    <div class="actions">
                      <a href="{{ route('livestock.edit', $animal->id) }}" class="btn btn-secondary">Edit</a>
                      <form action="{{ route('livestock.destroy', $animal->id) }}" method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this livestock?');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                      </form>
                    </div>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="8" style="text-align: center; padding: 2rem;">No livestock found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>

      <div class="pagination">
        {{ $livestock->links() }}
      </div>

    </div>

  </body>
</html>
