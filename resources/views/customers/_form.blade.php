@php
  // asegura variables
  /** @var \App\Models\Sakila\Customer|null $customer */
  $customer = $customer ?? null;
  $ignoreId = data_get($customer, 'customer_id');
@endphp

@if($errors->any())
  <div class="alert alert-danger">
    <ul class="mb-0">
      @foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach
    </ul>
  </div>
@endif

<div class="row g-3">
  <div class="col-md-3">
    <label class="form-label">Sucursal (store_id)</label>
    <select name="store_id" class="form-select" required>
      <option value="">Selecciona…</option>
      @foreach(($stores ?? []) as $s)
        <option value="{{ $s->store_id }}"
          @selected(old('store_id', data_get($customer, 'store_id')) == $s->store_id)>
          #{{ $s->store_id }} — {{ data_get($s, 'address.address', 's/dirección') }}
        </option>
      @endforeach
    </select>
  </div>

  <div class="col-md-3">
    <label class="form-label">Nombre</label>
    <input name="first_name" class="form-control" required
           value="{{ old('first_name', data_get($customer,'first_name','')) }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">Apellido</label>
    <input name="last_name" class="form-control" required
           value="{{ old('last_name', data_get($customer,'last_name','')) }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">Email</label>
    <input id="email" type="email" name="email" class="form-control"
           value="{{ old('email', data_get($customer,'email','')) }}">
    <div id="dup-email" class="form-text text-danger d-none">Email ya existe</div>
  </div>

  {{-- CURP (solo si existe la columna) --}}
  @if(!isset($hasCurp) || $hasCurp)
    <div class="col-md-3">
      <label class="form-label">CURP</label>
      <input id="curp" name="curp" class="form-control"
             value="{{ old('curp', data_get($customer,'curp','')) }}">
      <div id="dup-curp" class="form-text text-danger d-none">CURP ya existe</div>
    </div>
  @endif

  <div class="col-md-3">
    <label class="form-label">Activo</label>
    @php $activeVal = old('active', (int) data_get($customer, 'active', 1)); @endphp
    <select name="active" class="form-select">
      <option value="1" @selected($activeVal == 1)>Sí</option>
      <option value="0" @selected($activeVal == 0)>No</option>
    </select>
  </div>

  <div class="col-12"><hr></div>

  {{-- Dirección (opcional). Usa data_get para no romper si no hay address --}}
  {{-- Si estás editando, conserva address_id en hidden para no perder FK si no modifican campos --}}
  @if(data_get($customer,'address.address_id'))
    <input type="hidden" name="address_id" value="{{ data_get($customer,'address.address_id') }}">
  @endif

  <div class="col-md-6">
    <label class="form-label">Dirección</label>
    <input name="address" class="form-control"
           value="{{ old('address', data_get($customer,'address.address','')) }}">
  </div>

  <div class="col-md-6">
    <label class="form-label">Dirección 2</label>
    <input name="address2" class="form-control"
           value="{{ old('address2', data_get($customer,'address.address2','')) }}">
  </div>

  <div class="col-md-4">
    <label class="form-label">Distrito</label>
    <input name="district" class="form-control"
           value="{{ old('district', data_get($customer,'address.district','')) }}">
  </div>

  <div class="col-md-2">
    <label class="form-label">Ciudad (city_id)</label>
    <input name="city_id" type="number" class="form-control"
           value="{{ old('city_id', data_get($customer,'address.city_id','')) }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">CP</label>
    <input name="postal_code" class="form-control"
           value="{{ old('postal_code', data_get($customer,'address.postal_code','')) }}">
  </div>

  <div class="col-md-3">
    <label class="form-label">Teléfono</label>
    <input name="phone" class="form-control"
           value="{{ old('phone', data_get($customer,'address.phone','')) }}">
  </div>

  {{-- (Opcional) Lat/Lng si tu address.location es NOT NULL --}}
  {{-- 
  <div class="col-md-3">
    <label class="form-label">Latitud</label>
    <input name="lat" class="form-control" value="{{ old('lat') }}">
  </div>
  <div class="col-md-3">
    <label class="form-label">Longitud</label>
    <input name="lng" class="form-control" value="{{ old('lng') }}">
  </div>
  --}}
</div>

{{-- Validación duplicados vía AJAX --}}
<script>
document.addEventListener('DOMContentLoaded', () => {
  const email = document.getElementById('email');
  const curp  = document.getElementById('curp');
  const dupE  = document.getElementById('dup-email');
  const dupC  = document.getElementById('dup-curp');

  async function checkDup() {
    const params = new URLSearchParams();
    if (email && email.value) params.set('email', email.value);
    if (curp  && curp.value)  params.set('curp',  curp.value);
    @if($ignoreId) params.set('ignore_id', '{{ $ignoreId }}'); @endif
    if ([...params.keys()].length === 0) return;

    try {
      const res = await fetch('{{ route('customers.validate') }}?' + params.toString(), { headers: { 'X-Requested-With': 'XMLHttpRequest' }});
      if (!res.ok) return;
      const data = await res.json();
      if (dupE) dupE.classList.toggle('d-none', !(data.fields && data.fields.email));
      if (dupC) dupC.classList.toggle('d-none', !(data.fields && data.fields.curp));
    } catch (e) { /* silenciar */ }
  }

  if (email) email.addEventListener('blur', checkDup);
  if (curp)  curp.addEventListener('blur', checkDup);
});
</script>
