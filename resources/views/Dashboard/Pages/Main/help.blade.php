@extends('Dashboard.layout')
@section('title', 'Help | Dashboard')
@section('description', 'Access documentation, FAQs, and system guides to help you navigate and manage your administrative tools effectively.')
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
    Main content START -->
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">

                    <!-- SVG Shape -->
                    <svg class="position-absolute top-0 end-0 opacity-25" width="200" height="200" viewBox="0 0 200 200">
                        <circle cx="100" cy="100" r="100" fill="#0d6efd" />
                    </svg>

                    <div class="row align-items-center">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-2">
                                Help Center
                            </h2>
                            <p class="text-muted mb-3">
                                Your comprehensive guide to managing your dashboard and content efficiently. Find answers,
                                explore guides, and get the support you need instantly.
                            </p>
                        </div>

                        <div class="col-md-4 text-center d-none d-md-block">
                            <i class="bi bi-life-preserver text-primary" style="font-size: 80px;"></i>
                        </div>
                    </div>

                </div>

                <!-- Categories -->
                <div class="row g-3 mb-4" id="help-categories"></div>

                <!-- Topics -->
                <div class="card border-0 shadow-sm rounded-4 p-4" id="help-topics-section">
                    <h5 class="fw-bold mb-3">Help Topics</h5>
                    <div class="list-group list-group-flush" id="help-topics-container">
                        <div class="text-muted">Select a category above</div>
                    </div>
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
<script>
    const helpData = {

        general: {
            title: "General",
            icon: "bi-info-circle",
            color: "primary",
            items: [{
                    q: "What is the purpose of the dashboard?",
                    a: "The dashboard allows you to monitor views, likes, and posts, as well as track user activity and overall platform performance."
                },
                {
                    q: "What is the difference between writer, admin, and owner?",
                    a: "A writer can create and edit their own posts only. An admin can manage reports, users, and categories in addition to writer capabilities. The owner has full system access, including managing admins and assigning permissions."
                },
                {
                    q: "Why can’t I access certain pages?",
                    a: "Access is restricted based on your role. If you need access, you can request additional permissions from the owner."
                }
            ]
        },

        posts: {
            title: "Posts",
            icon: "bi-file-text",
            color: "primary",
            items: [{
                    q: "How can I create a new post?",
                    a: "Go to the Posts page and click on 'Add New Post', or access it from the navigation bar under Posts."
                },
                {
                    q: "How can I upload an image?",
                    a: "While creating a post, click the image upload button and select an image with the required dimensions to proceed."
                },
                {
                    q: "How can I edit a post?",
                    a: "Go to the Posts page and click the edit button. Note: You can only edit your own posts."
                },
                {
                    q: "How can I delete a post?",
                    a: "Go to the Posts page and click the delete button. Note: You can only delete your own posts."
                },
                {
                    q: "Why is my post not visible after publishing?",
                    a: "Only posts with 'live' status appear on the website. Make sure your post is not set to 'draft' and update its status to 'live'."
                },
                {
                    q: "Can I save a post as a draft?",
                    a: "Yes, you can save it as a draft, but it will not appear on the website until it is set to 'live'."
                },
                {
                    q: "How are posts ordered on the website?",
                    a: "Post ordering varies by section, but priority is generally given to posts with higher engagement and views."
                },
                {
                    q: "Are views counted automatically?",
                    a: "Yes, views are tracked automatically, even for visitors who are not logged in."
                }
            ]
        },

        categories: {
            title: "Categories",
            icon: "bi-folder",
            color: "warning",
            items: [{
                    q: "How can I create a new category?",
                    a: "Go to the Posts section in the navbar, select Categories, then click 'Add Category'. Note: You cannot create a category named 'Author' as it is a default system category."
                },
                {
                    q: "Can I edit a category name?",
                    a: "Yes, if you have permission and the category is not the default 'Author' category."
                },
                {
                    q: "What happens when a category is deleted?",
                    a: "All posts under that category will be reassigned to the default 'Author' category."
                },
                {
                    q: "How are categories ordered on the website?",
                    a: "Categories are ordered based on the number of posts they contain."
                }
            ]
        },

        users: {
            title: "Users",
            icon: "bi-people",
            color: "success",
            items: [{
                    q: "How can I view users?",
                    a: "From the Users page, click on any user to view their profile and details."
                },
                {
                    q: "How can I ban a user?",
                    a: "You can ban a user from the Users page or directly from a report if the user is involved."
                },
                {
                    q: "Can I edit user information?",
                    a: "No, user data is private and can only be modified by the user themselves."
                },
                {
                    q: "What happens when a user is deleted?",
                    a: "All their comments, interactions, and subscriptions will be permanently removed from the database."
                }
            ]
        },

        subscribers: {
            title: "Subscribers",
            icon: "bi-envelope",
            color: "danger",
            items: [{
                    q: "How can I view subscribers?",
                    a: "Go to the Users section in the navbar, then open the Email Subscribers page."
                },
                {
                    q: "How can I delete a subscriber?",
                    a: "On the Email Subscribers page, you can remove any email using the delete button."
                },
                {
                    q: "Is duplicate email submission prevented?",
                    a: "Yes, the system automatically prevents duplicate email subscriptions."
                }
            ]
        },

        contact: {
            title: "Contact",
            icon: "bi-chat",
            color: "info",
            items: [{
                    q: "How can I view messages?",
                    a: "Click on notifications in the navbar to see recent messages, then navigate to the inbox page."
                },
                {
                    q: "How can I reply to a message?",
                    a: "You can reply via the official Gmail interface, then confirm the reply in the dashboard, or take action such as deleting or banning the sender."
                },
                {
                    q: "How can I delete a message?",
                    a: "Messages can only be deleted after being handled. You can either reply and confirm or delete and ban the sender if unresolved."
                },
                {
                    q: "How can I ban a sender (IP)?",
                    a: "When viewing a message, you can choose to ban the sender’s IP directly while handling the message."
                }
            ]
        },

        notifications: {
            title: "Notifications",
            icon: "bi-bell",
            color: "warning",
            items: [{
                    q: "How do notifications work?",
                    a: "Notifications deliver updates about reports and user messages to all admins with the appropriate permissions."
                },
                {
                    q: "Are notifications updated automatically?",
                    a: "Yes, notifications update in real-time. Actions taken by one admin are reflected for others instantly."
                }
            ]
        },

        reports: {
            title: "Reports",
            icon: "bi-flag",
            color: "danger",
            items: [{
                    q: "What are reports in the system?",
                    a: "Reports are submitted by users to flag inappropriate or misleading comments for review."
                },
                {
                    q: "Where can I view all reports?",
                    a: "Click on the notifications icon in the navbar to see report counts and navigate to the reports page."
                },
                {
                    q: "How should I handle a report?",
                    a: "If the comment violates guidelines, you can delete it or ban the user. Otherwise, you may ignore the report."
                },
                {
                    q: "When should I take action on a report?",
                    a: "Action should be taken when content violates community standards or harms platform integrity."
                },
                {
                    q: "When can a report be ignored?",
                    a: "If the report is invalid or submitted by mistake and the content is appropriate."
                },
                {
                    q: "What actions can be taken after reviewing a report?",
                    a: "You can delete the comment, ban the comment author, or ignore the report."
                }
            ]
        },

        permissions: {
            title: "Permissions",
            icon: "bi-shield-lock",
            color: "secondary",
            items: [{
                    q: "What permissions are available for each role?",
                    a: "Writers can manage their own posts only. Admins can manage users, reports, messages, and categories. Owners have full system control, including managing admins and assigning roles."
                },
                {
                    q: "How is access to pages restricted?",
                    a: "Access is restricted based on your assigned role and permissions within the system."
                },
                {
                    q: "Why can’t I perform certain actions?",
                    a: "This depends on the system structure and the permissions assigned to your account by the owner."
                }
            ]
        },

        web: {
            title: "Web Control",
            icon: "bi-layout-text-window",
            color: "primary",
            items: [{
                    q: "How can I control homepage content?",
                    a: "The homepage is structured with fixed sections. Posts are automatically assigned based on their category and relevance."
                },
                {
                    q: "How are posts selected for the homepage header?",
                    a: "Edit the post and enable the 'Show in Header' option, then save your changes."
                },
                {
                    q: "How can I show or hide sections?",
                    a: "Go to Home Settings from the navbar and toggle sections on or off, then save changes."
                },
                {
                    q: "How can I edit the footer?",
                    a: "Go to Web Settings from the navbar, update the footer description field, and save changes."
                },
                {
                    q: "Why don’t changes appear immediately?",
                    a: "Some data is cached to improve performance. Changes will appear for new users immediately and for you after a short time."
                }
            ]
        }

    };
</script>
<script src="{{ asset('assets/js/help.js') }}"></script>
@endsection
