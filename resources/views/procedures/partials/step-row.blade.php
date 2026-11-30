<div class="step-row d-flex align-items-center gap-2 mb-2">
    <span class="step-number">{{ is_numeric($index) ? $index + 1 : '' }}</span>

    <input type="text" name="steps[{{ $index }}][name]" class="form-control" maxlength="150"
        value="{{ $step?->name }}" placeholder="{{ $ar ? 'اسم الخطوة' : 'Step name' }}">

    <input type="number" name="steps[{{ $index }}][price]" class="form-control price-input" min="0"
        step="0.01" value="{{ $step && $step->price !== null ? (float) $step->price : '' }}"
        placeholder="{{ $ar ? 'السعر (اختياري)' : 'Price (optional)' }}">

    <button type="button" class="btn btn-light border remove-step" title="{{ $ar ? 'حذف' : 'Remove' }}">
        <i class="fas fa-times"></i>
    </button>
</div>
