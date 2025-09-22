<form action="{{ $action }}" method="POST">
    @csrf
    @if($isEdit)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label for="title" class="form-label">Title</label>
        <input type="text" name="title" id="title"
               class="form-control"
               value="{{ old('title', $movie->title ?? '') }}" 
               @if($isView) readonly @endif required>
    </div>

    <div class="mb-3">
        <label for="screen_start" class="form-label">Screen Start</label>
        <input type="datetime-local" name="screen_start" id="screen_start"
               class="form-control"
               value="{{ old('screen_start', isset($movie->screen_start) ? \Carbon\Carbon::parse($movie->screen_start)->format('Y-m-d\TH:i') : '') }}"
               @if($isView) readonly @endif required>
    </div>

    <div class="mb-3">
        <label for="screen_end" class="form-label">Screen End</label>
        <input type="datetime-local" name="screen_end" id="screen_end"
               class="form-control"
               value="{{ old('screen_end', isset($movie->screen_end) ? \Carbon\Carbon::parse($movie->screen_end)->format('Y-m-d\TH:i') : '') }}"
               @if($isView) readonly @endif required>
    </div>

    <div class="mb-3">
        <label for="units" class="form-label">Units</label>
        <input type="number" name="units" id="units"
               class="form-control"
               value="{{ old('units', $movie->units ?? '') }}"
               @if($isView) readonly @endif required>
    </div>

    @unless($isView)
        <button type="submit" class="btn btn-success">
            {{ $isEdit ? 'Update Movie' : 'Add Movie' }}
        </button>
    @endunless
</form>
