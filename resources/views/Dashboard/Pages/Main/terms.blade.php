@extends('Dashboard.layout')
@section('title', 'Terms & Conditions | Dashboard')
@section('description', 'Review the terms of service, user agreements, and legal guidelines governing the use of the administrative system.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">Terms & Conditions</h2>
                            <p class="text-muted mb-3">Understand the rules and guidelines for using our platform.</p>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="bi bi-file-text text-primary" style="font-size: 80px;"></i>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h5 class="fw-bold mb-3">1. Scope of Use</h5>
                    <p class="text-muted">
                        This Admin Dashboard is provided exclusively for authorized personnel to manage platform content,
                        users, and system operations. Access is restricted based on assigned roles and permissions.
                        By accessing this dashboard, you agree to use it solely for legitimate administrative purposes
                        and in accordance with internal policies and system guidelines.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">2. Access Control & Responsibilities</h5>
                    <p class="text-muted">
                        Administrators are responsible for safeguarding the confidentiality of their login credentials and
                        are fully accountable for all activities performed under their accounts. Any form of unauthorized
                        access, credential sharing, or misuse of administrative privileges is strictly prohibited.
                        Administrators must operate strictly within the scope of their assigned roles and permissions and
                        must not exceed the authority granted to them.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">3. Content Management</h5>
                    <p class="text-muted">
                        Administrators have the ability to create, update, and delete content including posts, categories,
                        and user-generated data. All actions must align with platform standards and content policies.
                        Any modification or removal of content should be justified and performed responsibly to maintain
                        content integrity and user trust.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">4. User & Interaction Management</h5>
                    <p class="text-muted">
                        The dashboard provides tools to manage users, comments, reports, and interactions.
                        Administrators are expected to review reports objectively, handle violations fairly,
                        and take appropriate actions such as moderation, restriction, or account suspension when necessary.
                        Abuse of moderation tools or biased decision-making is not permitted.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">5. System Integrity</h5>
                    <p class="text-muted">
                        Administrators must refrain from performing any actions that could compromise system stability, data
                        integrity, or application performance. This includes, but is not limited to, unauthorized data
                        manipulation, bypassing established system logic, or executing operations outside the intended scope
                        and normal operational framework of the system.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">6. Accountability & Monitoring</h5>
                    <p class="text-muted">
                        All administrative actions may be logged and monitored for security and auditing purposes.
                        Administrators acknowledge that their activities can be reviewed to ensure compliance with policies
                        and to investigate any misuse or abnormal behavior.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">7. Enforcement</h5>
                    <p class="text-muted">
                        Violations of these terms may result in immediate suspension or termination of administrative
                        access,
                        along with further actions depending on the severity of the violation. The platform reserves the
                        right
                        to enforce these terms without prior notice to protect system integrity and user safety.
                    </p>

                </div>

            </div>
        </section>
    </main>
    <!-- **************** MAIN CONTENT END **************** -->
@endsection

@section('scripts')
    <!-- Vendors -->
@section('first-scripts')
    <script src="{{ asset('assets/vendor/bootstrap/dist/js/bootstrap.bundle.min.js') }}"></script>
@endsection
@endsection
