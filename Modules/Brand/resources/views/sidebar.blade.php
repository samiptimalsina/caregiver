<li class="{{ isRoute('admin.brand.*', 'active') }}">
    <a class="nav-link" href="{{ route('admin.brand.index') }}"><i class="fas fa-copyright"></i>
        <span>{{ __('Brands') }}</span>
    </a>
</li>
<li class="{{ isRoute('admin.certificates.*', 'active') }}">
    <a class="nav-link" href="{{ route('admin.certificates.index') }}"><i class="fas fa-award"></i>
        <span>{{ __('Certificates') }}</span>
    </a>
</li>