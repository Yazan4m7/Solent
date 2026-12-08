@push('theme-scopes') system-tenants-logo @endpush
@extends('layouts.app', ['pageSlug' => 'Edit Tenant Logo', 'platformAdminPage' => true])

@section('content')
    <link rel="stylesheet" href="{{ asset('assets/css/intel-dashboard-css/formplugins/cropperjs/cropper.css') }}">


    <div class="container-fluid py-3 tenant-logo-page">
        <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
                <h1 class="h3 mb-1">Edit tenant logos</h1>
                <div class="text-muted">{{ $tenant->name }} · {{ optional($tenant->primaryDomain)->host }}</div>
            </div>
            <a href="{{ route('system.tenants.index') }}" class="btn btn-outline-secondary">Back</a>
        </div>

        <div class="card tenant-logo-card">
            <form method="POST" action="{{ route('system.tenants.logo.update', $tenant) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="tenant-logo-card__body">
                    <div class="tenant-logo-required-note">Choose a file only to replace that logo. You can save checkbox changes without uploading images.</div>

                    <section class="tenant-logo-option" data-logo-field>
                        <div class="tenant-logo-preview">
                            <img class="{{ $currentLoginLogoForceWhite ? 'is-white' : '' }}" src="{{ asset($currentLoginLogoPath) }}" alt="Current {{ $tenant->name }} login logo" data-logo-preview-image data-logo-fallback="{{ asset(config('branding.defaults.login_logo_path')) }}">
                        </div>
                        <div>
                            <h2>Login screen logo</h2>
                            <p>Displayed above the tenant sign-in form.</p>
                            <label class="tenant-logo-upload" for="tenant-login-logo">
                                <input id="tenant-login-logo" name="login_logo" type="file" accept="image/png,image/jpeg,image/webp" data-logo-input>
                            </label>
                            <button type="button" class="tenant-logo-crop-button" data-logo-adjust-crop>Adjust crop</button>
                            @error('login_logo')
                                <div class="text-danger mt-2" role="alert">{{ $message }}</div>
                            @enderror
                            <div class="tenant-logo-help">PNG, JPG, or WebP. Maximum 5 MB. Between 64×64 and 4096×4096 pixels.</div>
                            <label class="tenant-logo-filter-toggle">
                                <input type="checkbox" name="login_logo_force_white" value="1" data-logo-white-toggle {{ old('login_logo_force_white', $currentLoginLogoForceWhite) ? 'checked' : '' }}>
                                <span>Make this logo completely white</span>
                            </label>
                        </div>
                    </section>

                    <section class="tenant-logo-option" data-logo-field>
                        <div class="tenant-logo-preview">
                            <img class="{{ $currentSidebarLogoForceWhite ? 'is-white' : '' }}" src="{{ asset($currentSidebarLogoPath) }}" alt="Current {{ $tenant->name }} sidebar logo" data-logo-preview-image data-logo-fallback="{{ asset(config('branding.defaults.sidebar_mark_path')) }}">
                        </div>
                        <div>
                            <h2>Sidebar logo</h2>
                            <p>Displayed at the top of the tenant side menu.</p>
                            <label class="tenant-logo-upload" for="tenant-sidebar-logo">
                                <input id="tenant-sidebar-logo" name="sidebar_logo" type="file" accept="image/png,image/jpeg,image/webp" data-logo-input>
                            </label>
                            <button type="button" class="tenant-logo-crop-button" data-logo-adjust-crop>Adjust crop</button>
                            @error('sidebar_logo')
                                <div class="text-danger mt-2" role="alert">{{ $message }}</div>
                            @enderror
                            <div class="tenant-logo-help">PNG, JPG, or WebP. Maximum 5 MB. Between 64×64 and 4096×4096 pixels.</div>
                            <label class="tenant-logo-filter-toggle">
                                <input type="checkbox" name="sidebar_logo_force_white" value="1" data-logo-white-toggle {{ old('sidebar_logo_force_white', $currentSidebarLogoForceWhite) ? 'checked' : '' }}>
                                <span>Make this logo completely white</span>
                            </label>
                        </div>
                    </section>

                    <div class="tenant-logo-actions">
                        <a href="{{ route('system.tenants.show', $tenant) }}" class="btn btn-outline-secondary">Cancel</a>
                        <button type="submit" class="btn btn-primary">Save logo settings</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="tenant-logo-crop-modal" data-logo-crop-modal hidden>
        <div class="tenant-logo-crop-dialog" role="dialog" aria-modal="true" aria-labelledby="tenant-logo-crop-title">
            <div class="tenant-logo-crop-header">
                <div>
                    <h2 id="tenant-logo-crop-title">Crop logo</h2>
                    <p>Drag and resize the box freely to keep exactly the icon, text, or both.</p>
                </div>
                <button type="button" class="tenant-logo-crop-close" data-logo-crop-cancel aria-label="Close crop editor">×</button>
            </div>
            <div class="tenant-logo-crop-stage">
                <img src="" alt="Selected logo crop preview" data-logo-crop-image>
            </div>
            <div class="tenant-logo-crop-error" data-logo-crop-error role="alert"></div>
            <div class="tenant-logo-crop-actions">
                <button type="button" class="btn btn-outline-secondary" data-logo-crop-cancel>Cancel</button>
                <button type="button" class="btn btn-outline-primary" data-logo-use-full>Use full image</button>
                <button type="button" class="btn btn-primary" data-logo-apply-crop>Apply crop</button>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/js/intel-dashboard-js/formplugins/cropperjs/cropper.js') }}"></script>
    <script>
        (function () {
            const modal = document.querySelector('[data-logo-crop-modal]');
            const cropImage = document.querySelector('[data-logo-crop-image]');
            const cropError = document.querySelector('[data-logo-crop-error]');
            const applyButton = document.querySelector('[data-logo-apply-crop]');
            const useFullButton = document.querySelector('[data-logo-use-full]');
            const cancelButtons = document.querySelectorAll('[data-logo-crop-cancel]');
            let cropper = null;
            let activeState = null;
            let activeSourceFile = null;
            let cropSourceUrl = null;

            function replaceInputFile(input, file) {
                const transfer = new DataTransfer();
                transfer.items.add(file);
                input.files = transfer.files;
            }

            function setCropError(message) {
                cropError.textContent = message || '';
                cropError.classList.toggle('is-visible', Boolean(message));
            }

            function closeCropEditor() {
                if (cropper) {
                    cropper.destroy();
                    cropper = null;
                }
                if (cropSourceUrl) {
                    URL.revokeObjectURL(cropSourceUrl);
                    cropSourceUrl = null;
                }
                modal.hidden = true;
                document.body.style.overflow = '';
                setCropError('');
                activeState = null;
                activeSourceFile = null;
            }

            function cancelCropEditor() {
                if (activeState && activeState.currentFile) {
                    replaceInputFile(activeState.input, activeState.currentFile);
                } else if (activeState) {
                    activeState.input.value = '';
                    activeState.preview.src = activeState.originalPreview;
                }
                closeCropEditor();
            }

            function commitFile(state, file, sourceFile) {
                if (state.previewUrl) {
                    URL.revokeObjectURL(state.previewUrl);
                }
                replaceInputFile(state.input, file);
                state.sourceFile = sourceFile;
                state.currentFile = file;
                state.previewUrl = URL.createObjectURL(file);
                state.preview.src = state.previewUrl;
                state.adjustButton.classList.add('is-visible');
                closeCropEditor();
            }

            function openCropEditor(state, file) {
                if (!window.Cropper) {
                    commitFile(state, file, file);
                    return;
                }

                activeState = state;
                activeSourceFile = file;
                cropSourceUrl = URL.createObjectURL(file);
                cropImage.src = cropSourceUrl;
                modal.hidden = false;
                document.body.style.overflow = 'hidden';
                setCropError('');

                cropper = new Cropper(cropImage, {
                    aspectRatio: NaN,
                    autoCropArea: 0.92,
                    background: false,
                    dragMode: 'move',
                    guides: true,
                    responsive: true,
                    restore: false,
                    viewMode: 1
                });
            }

            document.querySelectorAll('[data-logo-field]').forEach(function (field) {
                const input = field.querySelector('[data-logo-input]');
                const preview = field.querySelector('[data-logo-preview-image]');
                const adjustButton = field.querySelector('[data-logo-adjust-crop]');
                const whiteToggle = field.querySelector('[data-logo-white-toggle]');

                if (!input || !preview || !adjustButton || !whiteToggle) {
                    return;
                }

                function syncWhitePreview() {
                    preview.classList.toggle('is-white', whiteToggle.checked);
                }

                whiteToggle.addEventListener('change', syncWhitePreview);
                syncWhitePreview();

                const state = {
                    input: input,
                    preview: preview,
                    adjustButton: adjustButton,
                    originalPreview: preview.src,
                    sourceFile: null,
                    currentFile: null,
                    previewUrl: null
                };

                preview.addEventListener('error', function () {
                    const fallback = preview.dataset.logoFallback;
                    if (fallback && preview.src !== fallback) {
                        preview.src = fallback;
                    }
                });

                input.addEventListener('change', function () {
                    const file = input.files && input.files[0];
                    if (!file) {
                        return;
                    }

                    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) {
                        input.value = '';
                        window.alert('Choose a PNG, JPG, or WebP image.');
                        return;
                    }

                    openCropEditor(state, file);
                });

                adjustButton.addEventListener('click', function () {
                    if (state.sourceFile) {
                        openCropEditor(state, state.sourceFile);
                    }
                });
            });

            cancelButtons.forEach(function (button) {
                button.addEventListener('click', cancelCropEditor);
            });

            useFullButton.addEventListener('click', function () {
                if (activeState && activeSourceFile) {
                    commitFile(activeState, activeSourceFile, activeSourceFile);
                }
            });

            applyButton.addEventListener('click', function () {
                if (!cropper || !activeState || !activeSourceFile) {
                    return;
                }

                const cropData = cropper.getData(true);
                if (cropData.width < 64 || cropData.height < 64) {
                    setCropError('The selected crop must be at least 64 × 64 pixels.');
                    return;
                }

                const canvas = cropper.getCroppedCanvas({
                    maxHeight: 4096,
                    maxWidth: 4096,
                    imageSmoothingEnabled: true,
                    imageSmoothingQuality: 'high'
                });
                const state = activeState;
                const sourceFile = activeSourceFile;
                const mimeType = sourceFile.type;
                const extension = mimeType === 'image/jpeg' ? 'jpg' : mimeType.split('/')[1];

                applyButton.disabled = true;
                canvas.toBlob(function (blob) {
                    applyButton.disabled = false;
                    if (!blob) {
                        setCropError('Unable to crop this image. Try using the full image instead.');
                        return;
                    }

                    const croppedFile = new File([blob], 'cropped-logo.' + extension, {
                        type: mimeType,
                        lastModified: Date.now()
                    });
                    commitFile(state, croppedFile, sourceFile);
                }, mimeType, 0.92);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape' && !modal.hidden) {
                    cancelCropEditor();
                }
            });
        })();
    </script>
@endsection
