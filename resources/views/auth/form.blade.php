{{-- Expects: $action (post URL), $field (login input name), $label (login input label) --}}
<form id="login-form" action="{{ $action }}" method="post">
    @csrf
    <div class="field">
        <label for="login">{{ $label }}</label>
        <div class="control">
            <input type="text" id="login" name="{{ $field }}" value="{{ old($field) }}" autocomplete="username"
                autocapitalize="none" spellcheck="false" required autofocus
                @error($field) aria-invalid="true" aria-describedby="login-error" @enderror>
        </div>
        @error($field)
            <p class="field-error" id="login-error">{{ $message }}</p>
        @enderror
    </div>

    <div class="field">
        <label for="password">Password</label>
        <div class="control control-password">
            <input type="password" id="password" name="password" autocomplete="current-password" required
                @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
            <button type="button" class="reveal" id="reveal" aria-label="Show password">Show</button>
        </div>
        @error('password')
            <p class="field-error" id="password-error">{{ $message }}</p>
        @enderror
    </div>

    <button type="submit" class="submit">Sign in</button>
</form>
