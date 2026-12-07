@if(count($subCategories) > 0)
<div class="courses-widget mb-4 pb-1">
    <h4 class="widget-title">{{ __('Sub Categories') }}</h4>
<div class="courses-cat-list">
    <ul class="list-wrap">
        @foreach ($subCategories->sortBy('translation_name') as $category)
            <li>
                <div class="form-check">
                    <input @checked(in_array($category->id, $categoriesIds)) class="form-check-input category-checkbox" type="checkbox" value="{{ $category->id }}" id="cat_{{ $category->id }}">
                    <label class="form-check-label subcategory-filter-label" for="cat_{{ $category->id }}">
                        <span class="subcategory-filter-icon" aria-hidden="true">
                            @if ($category->icon)
                                <img src="{{ asset($category->icon) }}" alt="">
                            @else
                                <i class="fas fa-book-open"></i>
                            @endif
                        </span>
                        <span>{{ $category->translation_name }}</span>
                    </label>
                </div>
            </li>
        @endforeach
    </ul>
    <div class="show-more">
    </div>
</div>
 </div>
@endif