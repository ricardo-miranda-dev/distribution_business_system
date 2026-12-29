@extends('template')

@section('title','Crear Producto')

@push('css')

<style>
    #descripcion{
        resize: none;
    }
</style>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/css/bootstrap-select.min.css">
@endpush

@section('content')
<div class="container-fluid px-4">
        <h1 class="mt-4"> Crear Productos</h1>
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="{{route('panel')}}">Inicio</a></li>
            <li class="breadcrumb-item"><a href="{{route('productos.index')}}">Productos</a></li>
            <li class="breadcrumb-item active">Crear productos</li>
        </ol>

        <div id="producto-create-panel" class="container w-100 border border-3 border-primary rounded p-4 mt-3">
            <div id="producto-create-panel-inner">
                <div id="producto-create-global-error" class="alert alert-danger d-none mb-3" role="alert"></div>

                <form id="producto-create-form" action="{{ route('productos.store') }}" method="post" enctype="multipart/form-data">
                @csrf
                <div class="row g-3">
                    <div class="col-md-6 mb-2">
                        <label for='codigo' class="form-label">Código:</label>
                        <input type="text" id="codigo" name="codigo" class="form-control" value="{{ old('codigo') }}">
                        @error('codigo')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="codigo"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='nombre' class="form-label">Nombre:</label>
                        <input type="text" id="nombre" name="nombre" class="form-control" value="{{ old('nombre') }}">
                        @error('nombre')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="nombre"></span>
                    </div>
                    <div class="col-md-12 mb-2">
                        <label for='descripcion' class="form-label">Descripción:</label>
                        <textarea name="descripcion" id="descripcion" rows="3" class="form-control">{{ old('descripcion') }}</textarea>
                        @error('descripcion')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="descripcion"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='fecha_vencimiento' class="form-label">Fecha de vencimiento:</label>
                        <input type="date" id="fecha_vencimiento" name="fecha_vencimiento" class="form-control" value="{{ old('fecha_vencimiento') }}">
                        @error('fecha_vencimiento')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="fecha_vencimiento"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='img_path' class="form-label">Imagen:</label>
                        <input type="file" id="img_path" name="img_path" class="form-control" accept="image/*">
                        @error('img_path')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="img_path"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='marca_id' class="form-label">Marca:</label>
                        <select data-size="4" title="Seleccione una marca" data-live-search="true" id="marca_id" name="marca_id" class="form-control selectpicker show-tick">
                            @foreach($marcas as $marca)
                            <option value="{{ $marca->id }}" {{ old('marca_id') == $marca->id ? 'selected' : '' }}>{{ $marca->nombre }}</option>
                            @endforeach
                        </select>
                        @error('marca_id')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="marca_id"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='presentacione_id' class="form-label">Presentacion:</label>
                        <select data-size="4" title="Seleccione una presentación" data-live-search="true" id="presentacione_id" name="presentacione_id" class="form-control selectpicker show-tick">
                            @foreach($presentaciones as $presentacione)
                            <option value="{{ $presentacione->id }}" {{ old('presentacione_id') == $presentacione->id ? 'selected' : '' }}>{{ $presentacione->nombre }}</option>
                            @endforeach
                        </select>
                        @error('presentacione_id')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="presentacione_id"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for="categorias_select" class="form-label">Categorias:</label>
                        <select data-size="4" title="Seleccione las categorias" data-live-search="true" id="categorias_select" name="categorias[]" class="form-control selectpicker show-tick" multiple>
                            @foreach($categorias as $categoria)
                            <option value="{{ $categoria->id }}" {{ in_array($categoria->id, (array) old('categorias', [])) ? 'selected' : '' }}>{{ $categoria->nombre }}</option>
                            @endforeach
                        </select>
                        @error('categorias')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        @error('categorias.*')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="categorias"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='regsan' class="form-label">Registro Sanitario:</label>
                        <input type="text" id="regsan" name="regsan" class="form-control" value="{{ old('regsan') }}">
                        @error('regsan')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="regsan"></span>
                    </div>
                    <div class="col-md-6 mb-2">
                        <label for='ubicacion' class="form-label">Ubicación:</label>
                        <input type="text" id="ubicacion" name="ubicacion" class="form-control" value="{{ old('ubicacion') }}">
                        @error('ubicacion')
                        <small class="text-danger">{{ '* '.$message }}</small>
                        @enderror
                        <span class="text-danger small js-ajax-error d-none" data-field="ubicacion"></span>
                    </div>
                    <div class="col-md-12">
                        <button type="submit" id="producto-create-submit" class="btn btn-primary">Guardar</button>
                    </div>
                </div>
            </form>
            </div>
        </div>
</div>
@endsection

@push('js')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap-select@1.14.0-beta3/dist/js/bootstrap-select.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    function escapeHtml(text) {
        if (text === null || text === undefined) {
            return '';
        }
        const div = document.createElement('div');
        div.textContent = text;
        return div.innerHTML;
    }

    function clearAjaxErrors() {
        document.querySelectorAll('.js-ajax-error').forEach(function (el) {
            el.textContent = '';
            el.classList.add('d-none');
        });
        const g = document.getElementById('producto-create-global-error');
        if (g) {
            g.textContent = '';
            g.classList.add('d-none');
        }
    }

    function showValidationErrors(errors) {
        clearAjaxErrors();
        Object.keys(errors).forEach(function (key) {
            const base = key.split('.')[0];
            const el = document.querySelector('.js-ajax-error[data-field="' + base + '"]');
            const msg = Array.isArray(errors[key]) ? errors[key][0] : String(errors[key]);
            if (el) {
                el.textContent = msg;
                el.classList.remove('d-none');
            } else {
                const g = document.getElementById('producto-create-global-error');
                if (g) {
                    g.textContent = (g.textContent ? g.textContent + ' ' : '') + msg;
                    g.classList.remove('d-none');
                }
            }
        });
    }

    function buildSuccessHtml(data) {
        const p = data.product;
        const u = data.urls;
        const imgBtn = data.image_url
            ? '<button type="button" class="btn btn-outline-primary mb-3" id="ajax-producto-btn-ver-imagen" data-image-url=' + JSON.stringify(data.image_url) + ' data-nombre-producto=' + JSON.stringify(p.nombre) + '><i class="fa-regular fa-image me-1"></i> Visualizar imagen</button>'
            : '<span class="text-muted small d-block mb-3">Sin imagen adjunta</span>';
        return (
            '<div class="p-2">' +
            '<p class="text-muted mb-4">El producto quedó guardado. Puedes ver la ficha completa, volver al listado o registrar otro.</p>' +
            '<dl class="row mb-0">' +
            '<dt class="col-sm-3">Código</dt><dd class="col-sm-9">' + escapeHtml(p.codigo) + '</dd>' +
            '<dt class="col-sm-3">Nombre</dt><dd class="col-sm-9">' + escapeHtml(p.nombre) + '</dd>' +
            '</dl>' +
            '<div class="mt-3">' + imgBtn + '</div>' +
            '<hr class="my-4">' +
            '<div class="d-flex flex-wrap gap-2">' +
            '<a href="' + escapeHtml(u.show) + '" class="btn btn-secondary">Ver ficha completa</a>' +
            '<a href="' + escapeHtml(u.index) + '" class="btn btn-outline-secondary">Ir al listado</a>' +
            '<a href="' + escapeHtml(u.create) + '" class="btn btn-primary">Registrar otro</a>' +
            '</div></div>'
        );
    }

    document.addEventListener('DOMContentLoaded', function () {
        $('.selectpicker').selectpicker();

        const form = document.getElementById('producto-create-form');
        const inner = document.getElementById('producto-create-panel-inner');
        const panel = document.getElementById('producto-create-panel');
        if (!form || !inner || !panel) {
            return;
        }

        panel.addEventListener('click', function (ev) {
            const btn = ev.target.closest('#ajax-producto-btn-ver-imagen');
            if (!btn || !btn.dataset.imageUrl) {
                return;
            }
            ev.preventDefault();
            const imageUrl = btn.dataset.imageUrl;
            const nombre = btn.dataset.nombreProducto || '';
            Swal.fire({
                title: nombre,
                width: 'min(92vw, 900px)',
                padding: '1rem',
                html: '<div class="text-center">' +
                    '<img src=' + JSON.stringify(imageUrl) + ' alt="" loading="lazy" ' +
                    'class="img-fluid rounded border border-4" ' +
                    'style="max-height:70vh;width:100%;object-fit:contain;">' +
                    '</div>',
                showCloseButton: true,
                confirmButtonText: 'Cerrar',
                focusConfirm: false,
            });
        });

        form.addEventListener('submit', function (e) {
            e.preventDefault();

            clearAjaxErrors();
            const submitBtn = document.getElementById('producto-create-submit');
            if (submitBtn) {
                submitBtn.disabled = true;
            }

            const formData = new FormData(form);
            const tokenMeta = document.querySelector('meta[name="csrf-token"]');
            const token = tokenMeta ? tokenMeta.getAttribute('content') : '';

            fetch(form.action, {
                method: 'POST',
                body: formData,
                credentials: 'same-origin',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': token,
                },
            })
                .then(function (response) {
                    return response.json().then(function (data) {
                        return { ok: response.ok, status: response.status, data: data };
                    });
                })
                .then(function (result) {
                    if (result.status === 422 && result.data.errors) {
                        showValidationErrors(result.data.errors);
                        return;
                    }
                    if (!result.ok) {
                        const msg = (result.data && result.data.message)
                            ? result.data.message
                            : 'No se pudo guardar el producto.';
                        Swal.fire({ icon: 'error', title: 'Error', text: msg });
                        return;
                    }
                    if (result.data.success) {
                        if (window.history && window.history.replaceState) {
                            window.history.replaceState(null, '', window.location.href);
                        }
                        const Toast = Swal.mixin({
                            toast: true,
                            position: 'top-end',
                            showConfirmButton: false,
                            timer: 3000,
                        });
                        Toast.fire({ icon: 'success', title: result.data.message || 'Producto registrado' });

                        inner.innerHTML = buildSuccessHtml(result.data);
                    }
                })
                .catch(function () {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error de red',
                        text: 'No se pudo completar la solicitud. Puedes intentar de nuevo o enviar el formulario sin JavaScript.',
                    });
                })
                .finally(function () {
                    const b = document.getElementById('producto-create-submit');
                    if (b) {
                        b.disabled = false;
                    }
                });
        });
    });
})();
</script>
@endpush
