<div class="mb-3">
    <label class="form-label">Fecha</label>
    <input
        type="date"
        name="fecha"
        class="form-control"
        value="{{ old('fecha', $preventa->fecha ?? '') }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Total</label>
    <input
        type="number"
        step="0.01"
        name="total"
        class="form-control"
        value="{{ old('total', $preventa->total ?? '') }}"
        required>
</div>

<div class="mb-3">
    <label class="form-label">Estado</label>

    <select name="estado" class="form-control">

        <option value="Pendiente"
        {{ old('estado', $preventa->estado ?? '')=='Pendiente' ? 'selected' : '' }}>
            Pendiente
        </option>

        <option value="Confirmada"
        {{ old('estado', $preventa->estado ?? '')=='Confirmada' ? 'selected' : '' }}>
            Confirmada
        </option>

        <option value="Cancelada"
        {{ old('estado', $preventa->estado ?? '')=='Cancelada' ? 'selected' : '' }}>
            Cancelada
        </option>

    </select>
</div>