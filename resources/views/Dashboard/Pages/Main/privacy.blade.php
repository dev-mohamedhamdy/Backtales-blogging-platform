@extends('Dashboard.layout')
@section('title', 'Privacy Policy | Dashboard')
@section('description', 'Review and manage the system privacy policy, data handling practices, and user information protection standards.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-success bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">
                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">Privacy Policy</h2>
                            <p class="text-muted mb-3">Learn how we collect, use, and protect your data.</p>
                        </div>
                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="bi bi-shield-lock text-success" style="font-size: 80px;"></i>
                        </div>
                    </div>
                </div>

                <div class="card border-0 shadow-sm rounded-4 p-4">

                    <h5 class="fw-bold mb-3">1. Administrative Data Access</h5>
                    <p class="text-muted">
                        Administrators may have access to user-related data, including account information,
                        interaction data, and submitted content. This access is granted strictly for operational
                        purposes such as moderation, support, and system management.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">2. Data Handling Responsibilities</h5>
                    <p class="text-muted">
                        All accessed data must be handled with the highest level of confidentiality. Administrators are
                        strictly prohibited from copying, sharing, exporting, or otherwise misusing user data outside the
                        scope of their authorized duties or without explicit approval. Any use of such data must be directly
                        related to legitimate platform operations and fully compliant with established privacy standards.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">3. Data Usage Within the System</h5>
                    <p class="text-muted">
                        Administrative actions involving user data include reviewing reports, moderating comments,
                        managing accounts, and analyzing system activity. These operations are essential to maintain
                        platform quality, enforce policies, and improve user experience.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">4. Security Measures</h5>
                    <p class="text-muted">
                        The system implements authentication controls, role-based access, and secure session management
                        to ensure that only authorized administrators can access sensitive data. Administrators are expected
                        to follow best practices such as using strong passwords and avoiding access from untrusted devices.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">5. Activity Logging</h5>
                    <p class="text-muted">
                        Administrative activities may be logged for monitoring and auditing purposes. These logs help ensure
                        accountability, detect suspicious behavior, and maintain transparency within the system.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">6. Data Protection & Compliance</h5>
                    <p class="text-muted">
                        The platform implements appropriate technical and organizational measures to safeguard stored data.
                        Administrators are required to adhere to all applicable data protection practices and must ensure
                        that user privacy is respected in all operations performed within the system.
                    </p>

                    <h5 class="fw-bold mt-4 mb-3">7. Policy Updates</h5>
                    <p class="text-muted">
                        This policy may be updated periodically to reflect changes in system functionality or regulatory
                        requirements.
                        Administrators are responsible for staying informed about updates and adhering to the latest version
                        of the policy.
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
