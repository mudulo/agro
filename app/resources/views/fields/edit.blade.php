<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Field</title>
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

      .btn-secondary {
        background: #2d3748;
        color: #a0aec0;
      }

      .btn-secondary:hover {
        background: #4a5568;
        color: #e8e6e3;
      }

      .panel {
        background: #1a1f26;
        border: 1px solid #2d3748;
        max-width: 600px;
      }

      .panel-header {
        padding: 1.25rem 1.5rem;
        border-bottom: 1px solid #2d3748;
      }

      .panel-title {
        font-size: 0.95rem;
        font-weight: 700;
        color: #e8e6e3;
        letter-spacing: -0.01em;
      }

      .panel-body {
        padding: 2rem 1.5rem;
      }

      .form-group {
        margin-bottom: 1.5rem;
      }

      label {
        display: block;
        font-size: 0.85rem;
        font-weight: 600;
        color: #a0aec0;
        margin-bottom: 0.5rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
      }

      input[type="text"],
      input[type="number"],
      select,
      textarea {
        width: 100%;
        padding: 0.75rem 1rem;
        background: #0f1419;
        border: 1px solid #2d3748;
        color: #e8e6e3;
        font-size: 0.9rem;
        font-family: 'Manrope', sans-serif;
      }

      textarea {
        min-height: 100px;
        resize: vertical;
      }

      input[type="text"]:focus,
      input[type="number"]:focus,
      select:focus,
      textarea:focus {
        outline: none;
        border-color: #a8dadc;
      }

      .error {
        color: #f56565;
        font-size: 0.8rem;
        margin-top: 0.25rem;
      }

      .form-actions {
        display: flex;
        gap: 1rem;
        margin-top: 2rem;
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
        <a href="/fields" class="nav-item active">Fields</a>
        <a href="#" class="nav-item">Livestock</a>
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
          <h1>Edit Field</h1>
        </div>
        <a href="{{ route('fields.index') }}" class="btn btn-secondary">← Back</a>
      </div>

      <div class="panel">
        <div class="panel-header">
          <div class="panel-title">Field Details</div>
        </div>
        <div class="panel-body">
          <form action="{{ route('fields.update', $field->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
              <label for="name">Field Name</label>
              <input type="text" id="name" name="name" value="{{ old('name', $field->name) }}" required>
              @error('name')
                <div class="error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="size">Size (Acres)</label>
              <input type="number" id="size" name="size" value="{{ old('size', $field->size) }}" step="0.01" min="0" required>
              @error('size')
                <div class="error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="crop_type">Crop Type</label>
              <input type="text" id="crop_type" name="crop_type" value="{{ old('crop_type', $field->crop_type) }}">
              @error('crop_type')
                <div class="error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="status">Status</label>
              <select id="status" name="status" required>
                <option value="active" {{ old('status', $field->status) == 'active' ? 'selected' : '' }}>Active</option>
                <option value="fallow" {{ old('status', $field->status) == 'fallow' ? 'selected' : '' }}>Fallow</option>
                <option value="maintenance" {{ old('status', $field->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
              </select>
              @error('status')
                <div class="error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-group">
              <label for="location">Location</label>
              <textarea id="location" name="location">{{ old('location', $field->location) }}</textarea>
              @error('location')
                <div class="error">{{ $message }}</div>
              @enderror
            </div>

            <div class="form-actions">
              <button type="submit" class="btn btn-primary">Update Field</button>
              <a href="{{ route('fields.index') }}" class="btn btn-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>

    </div>

  </body>
</html>
