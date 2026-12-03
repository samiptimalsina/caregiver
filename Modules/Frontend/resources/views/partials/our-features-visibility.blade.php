<div class="form-group">
    <div class="control-label">{{ __('Show Our Features Section') }}</div>
    <label class="custom-switch mt-2">
        <input @checked($sectionSetting?->our_features_section) type="checkbox" name="our_features_section" value="1"
            class="custom-switch-input">
        <span class="custom-switch-indicator"></span>
    </label>
</div>
