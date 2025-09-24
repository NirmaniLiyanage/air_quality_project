<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <title>Register | AQMS</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta content="A fully responsive admin theme which can be used to build CRM, CMS,ERP etc." name="description" />
    <meta content="Techzaa" name="author" />

    <link rel="shortcut icon" href="{{ asset('assets/images/favicon.ico') }}">

    <!-- App css -->
    <link href="{{ asset('assets/css/app.min.css') }}" rel="stylesheet" type="text/css" id="app-style" />
    <link href="{{ asset('assets/css/icons.min.css') }}" rel="stylesheet" type="text/css" />
</head>

<body class="authentication-bg">
    <div class="account-pages pt-2 pt-sm-5 pb-4 pb-sm-5 position-relative">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-xxl-8 col-lg-10">
                    <div class="card overflow-hidden bg-opacity-25">
                        <div class="row g-0">
                            <div class="col-lg-6 d-none d-lg-block p-2">
                                <img src="{{ asset('assets/images/aqmslogo.jpg') }}" alt="" class="img-fluid rounded h-100">
                            </div>

                            <div class="col-lg-6">
                                <div class="d-flex flex-column h-100">
                                    <div class="p-4 my-auto">
                                        <h4 class="fs-20">Register</h4>

                                        {{-- Global flashes + validation summary --}}
                                        @if (session('status'))
                                            <div class="alert alert-success">{{ session('status') }}</div>
                                        @endif
                                        @if (session('error'))
                                            <div class="alert alert-danger">{{ session('error') }}</div>
                                        @endif
                                        @if ($errors->any())
                                            <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                    @foreach ($errors->all() as $error)
                                                        <li>{{ $error }}</li>
                                                    @endforeach
                                                </ul>
                                            </div>
                                        @endif

                                        <!-- form -->
                                        <form method="POST" action="{{ route('register') }}">
                                            @csrf

                                            <div class="mb-2">
                                                <x-label for="name" value="{{ __('Name') }}" />
                                                <x-input id="name"
                                                         class="form-control"
                                                         type="text"
                                                         name="name"
                                                         :value="old('name')"
                                                         required
                                                         autofocus
                                                         autocomplete="name" />
                                            </div>

                                            <div class="mb-2">
                                                <x-label for="email" value="{{ __('Email') }}" />
                                                <x-input id="email"
                                                         class="form-control"
                                                         type="email"
                                                         name="email"
                                                         :value="old('email')"
                                                         required
                                                         autocomplete="username" />
                                            </div>

                                            <div class="mb-2">
                                                <x-label for="password" value="{{ __('Password') }}" />
                                                <x-input id="password"
                                                         class="form-control"
                                                         type="password"
                                                         name="password"
                                                         required
                                                         autocomplete="new-password" />
                                            </div>

                                            <div class="mb-2">
                                                <x-label for="password_confirmation" value="{{ __('Confirm Password') }}" />
                                                <x-input id="password_confirmation"
                                                         class="form-control"
                                                         type="password"
                                                         name="password_confirmation"
                                                         required
                                                         autocomplete="new-password" />
                                            </div>

                                            @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                                <div class="mt-2">
                                                    <x-label for="terms">
                                                        <div class="d-flex align-items-center">
                                                            <x-checkbox name="terms" id="terms" required />
                                                            <div class="ms-2">
                                                                {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                                                    'terms_of_service' =>
                                                                        '<a target="_blank" href="' .
                                                                        route('terms.show') .
                                                                        '" class="underline text-sm text-gray-600 hover:text-gray-900">' .
                                                                        __('Terms of Service') .
                                                                        '</a>',
                                                                    'privacy_policy' =>
                                                                        '<a target="_blank" href="' .
                                                                        route('policy.show') .
                                                                        '" class="underline text-sm text-gray-600 hover:text-gray-900">' .
                                                                        __('Privacy Policy') .
                                                                        '</a>',
                                                                ]) !!}
                                                            </div>
                                                        </div>
                                                    </x-label>
                                                </div>
                                            @endif

                                            <div class="d-flex justify-content-end mt-4">
                                                <x-button class="btn btn-primary fw-semibold">
                                                    {{ __('Register') }}
                                                </x-button>
                                            </div>
                                        </form>
                                        <!-- end form-->
                                    </div>
                                </div>
                            </div> <!-- end col -->
                        </div>
                    </div>
                </div>
                <!-- end row -->
            </div>

            <div class="row">
                <div class="col-12 text-center">
                    <p class="text-dark-emphasis">
                        Already have account?
                        <a href="{{ route('login') }}" class="text-dark fw-bold ms-1 link-offset-3 text-decoration-underline"><b>Log In</b></a>
                    </p>
                </div>
            </div>
        </div>
    </div>

    <footer class="footer footer-alt fw-medium">
        <span class="text-dark">
            <script>document.write(new Date().getFullYear())</script> © AQMS - Nirmani Liayanage
        </span>
    </footer>

    <script src="{{ asset('assets/js/vendor.min.js') }}"></script>
    <script src="{{ asset('assets/js/app.min.js') }}"></script>
</body>

</html>
