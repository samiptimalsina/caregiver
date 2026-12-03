@if ($code == $languages->first()->code)
    <div class="col-12">
        <div class="card card-primary">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4>{{ __('Board of Directors') }}</h4>
                <button type="button" class="btn btn-primary" id="add-board-director">
                    {{ __('Add Board Member') }}
                </button>
            </div>
            <div class="card-body">
                <input type="hidden" name="board_directors_submitted" value="1">
                <p class="text-muted">{{ __('Manage the board members and their profile photos shown on the About Us page.') }}</p>
                <div id="board-directors-list">
                    @foreach ($boardDirectors as $index => $director)
                        <div class="board-director-row border rounded p-3 mb-3" data-index="{{ $index }}">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h5 class="mb-0">{{ __('Board Member') }}</h5>
                                <button type="button" class="btn btn-sm btn-danger remove-board-director">
                                    {{ __('Remove') }}
                                </button>
                            </div>
                            <div class="row">
                                <div class="col-md-4 form-group">
                                    <label>{{ __('Name') }}</label>
                                    <input type="text" class="form-control" name="board_directors[{{ $index }}][name]"
                                        value="{{ data_get($director, 'name') }}" maxlength="255" required>
                                    @error("board_directors.$index.name")
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>{{ __('Role') }}</label>
                                    <input type="text" class="form-control" name="board_directors[{{ $index }}][role]"
                                        value="{{ data_get($director, 'role') }}" maxlength="255">
                                    @error("board_directors.$index.role")
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-md-4 form-group">
                                    <label>{{ __('Profile Photo') }}</label>
                                    <input type="file" class="form-control board-director-image"
                                        name="board_directors[{{ $index }}][image]" accept="image/jpeg,image/png,image/gif,image/webp">
                                    <small class="form-text text-muted">{{ __('Maximum file size: 2 MB.') }}</small>
                                    @if (data_get($director, 'image'))
                                        <img class="board-director-preview mt-2" src="{{ asset(data_get($director, 'image')) }}"
                                            alt="{{ data_get($director, 'name') }}" style="width: 96px; height: 96px; object-fit: cover;">
                                    @else
                                        <img class="board-director-preview mt-2 d-none" alt="{{ __('Selected profile photo') }}"
                                            style="width: 96px; height: 96px; object-fit: cover;">
                                    @endif
                                    @error("board_directors.$index.image")
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                                <div class="col-12 form-group">
                                    <label>{{ __('Description') }}</label>
                                    <textarea class="form-control" name="board_directors[{{ $index }}][description]" rows="2"
                                        maxlength="1000">{{ data_get($director, 'description') }}</textarea>
                                    @error("board_directors.$index.description")
                                        <span class="text-danger">{{ $message }}</span>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('board_directors')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>
    </div>

    <template id="board-director-template">
        <div class="board-director-row border rounded p-3 mb-3" data-index="__INDEX__">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">{{ __('Board Member') }}</h5>
                <button type="button" class="btn btn-sm btn-danger remove-board-director">{{ __('Remove') }}</button>
            </div>
            <div class="row">
                <div class="col-md-4 form-group">
                    <label>{{ __('Name') }}</label>
                    <input type="text" class="form-control" name="board_directors[__INDEX__][name]" maxlength="255" required>
                </div>
                <div class="col-md-4 form-group">
                    <label>{{ __('Role') }}</label>
                    <input type="text" class="form-control" name="board_directors[__INDEX__][role]" maxlength="255">
                </div>
                <div class="col-md-4 form-group">
                    <label>{{ __('Profile Photo') }}</label>
                    <input type="file" class="form-control board-director-image"
                        name="board_directors[__INDEX__][image]" accept="image/jpeg,image/png,image/gif,image/webp">
                    <img class="board-director-preview mt-2 d-none" alt="{{ __('Selected profile photo') }}"
                        style="width: 96px; height: 96px; object-fit: cover;">
                </div>
                <div class="col-12 form-group">
                    <label>{{ __('Description') }}</label>
                    <textarea class="form-control" name="board_directors[__INDEX__][description]" rows="2" maxlength="1000"></textarea>
                </div>
            </div>
        </div>
    </template>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                const list = document.getElementById('board-directors-list');
                const template = document.getElementById('board-director-template');
                const addButton = document.getElementById('add-board-director');
                let nextIndex = Array.from(list.querySelectorAll('.board-director-row'))
                    .reduce((maxIndex, row) => Math.max(maxIndex, Number(row.dataset.index) + 1), 0);

                const updateAddButton = function () {
                    addButton.disabled = list.querySelectorAll('.board-director-row').length >= 20;
                };
                updateAddButton();

                addButton.addEventListener('click', function () {
                    const row = template.content.firstElementChild.cloneNode(true);
                    row.dataset.index = nextIndex;
                    row.innerHTML = row.innerHTML.replaceAll('__INDEX__', nextIndex);
                    nextIndex++;
                    list.appendChild(row);
                    updateAddButton();
                });

                list.addEventListener('click', function (event) {
                    if (event.target.closest('.remove-board-director')) {
                        event.target.closest('.board-director-row').remove();
                        updateAddButton();
                    }
                });

                list.addEventListener('change', function (event) {
                    if (!event.target.matches('.board-director-image') || !event.target.files[0]) {
                        return;
                    }

                    const preview = event.target.closest('.board-director-row').querySelector('.board-director-preview');
                    preview.src = URL.createObjectURL(event.target.files[0]);
                    preview.classList.remove('d-none');
                });
            });
        </script>
    @endpush
@endif
