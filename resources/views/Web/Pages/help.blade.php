@extends('Web.layout')
@section('title', 'Help Center & FAQ | ' . config('app.name'))
@section('description', 'Find answers to frequently asked questions and get the support you need to navigate ' . config('app.name') . '.')
@section('author', config('app.name'))

@section('og-title', 'Help & Support | ' . config('app.name'))
@section('og-description', 'Need assistance? Browse our help guides and tutorials to make the most of our services.')
@section('og-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('og-type', 'website')

@section('twitter-title', 'Help & Support | ' . config('app.name'))
@section('twitter-description', 'Need assistance? Browse our help guides and tutorials to make the most of our services.')
@section('twitter-image', asset('storage/dashboard/assets/images/web-setting/' . $webSettings->logo))
@section('main')
    <!-- **************** MAIN CONTENT START **************** -->
    <main>
        <!-- =======================
    Main content START -->
        <section class="position-relative pt-0">
            <div class="container">

                <div class="bg-primary bg-opacity-10 rounded-4 p-4 p-md-5 mb-4 position-relative overflow-hidden mt-2">

                    <svg class="position-absolute top-0 end-0 opacity-25 mt-n5 me-n5" width="250" height="250"
                        viewBox="0 0 100 100" preserveAspectRatio="none">
                        <path d="M0 0 L100 0 L100 100 Z" fill="#0d6efd" opacity="0.1"></path>
                        <circle cx="80" cy="20" r="30" fill="#0d6efd" opacity="0.2"></circle>
                    </svg>

                    <div class="row align-items-center position-relative">
                        <div class="col-md-8">
                            <h2 class="fw-bold mb-3 text-dark">
                                How can we guide you today?
                            </h2>

                            <p class="text-secondary mb-0 lg shadow-none" style="max-width: 600px; line-height: 1.6;">
                                Explore our tailored guides designed to help you master your dashboard and elevate your
                                content. Find instant solutions to all your questions in one place.
                            </p>
                        </div>

                        <div class="col-md-4 text-center d-none d-md-block">
                            <div class="position-relative">
                                <i class="bi bi-patch-question-fill text-primary"
                                    style="font-size: 100px; filter: drop-shadow(2px 4px 6px rgba(13, 110, 253, 0.2));"></i>
                                <span
                                    class="position-absolute top-0 start-100 translate-middle badge border border-light rounded-circle bg-success p-2">
                                    <span class="visually-hidden">Support Online</span>
                                </span>
                            </div>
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
        account: {
            title: "Account & Authentication",
            icon: "bi-person-lock",
            color: "primary",
            items: [{
                    q: "How can I create an account?",
                    a: "You can create an account through the registration page by entering your basic information such as name, email, and password. After submitting the form, your account will be created and you will be logged in مباشرة."
                },
                {
                    q: "I didn’t receive the activation email. What should I do?",
                    a: "First, check your spam folder. If you still can’t find it, you can request a new activation link from the login page. If the issue persists, make sure the email you entered is correct or contact support."
                },
                {
                    q: "I forgot my password. What should I do?",
                    a: "You can use the 'Forgot Password' option on the login page. You will be redirected to verify your email using a code, and after verification, you will be taken to a page where you can securely set a new password."
                },
                {
                    q: "How can I change my email or password?",
                    a: "You can update your account information from the settings page. However, if you change your email, your account will become unverified and you won’t be able to perform any activities until you verify the new email."
                },
                {
                    q: "Can I delete my account?",
                    a: "Currently, you cannot delete your account from the settings. You can request account deletion by contacting the support team."
                }
            ]
        },

        search: {
            title: "Search",
            icon: "bi-search",
            color: "success",
            items: [{
                    q: "How can I search for content?",
                    a: "You can use the search bar on the website to enter keywords related to the article or topic you are looking for, and relevant results will be displayed مباشرة."
                },
                {
                    q: "Why are no search results appearing?",
                    a: "This may be due to using inaccurate keywords or the absence of matching content. Try using simpler or different keywords for better results."
                },
                {
                    q: "How can I improve search results?",
                    a: "Use clear and direct keywords, and avoid long sentences. You can also search using a category name or a specific topic."
                }
            ]
        },

        home: {
            title: "Home",
            icon: "bi-house",
            color: "primary",
            items: [{
                    q: "What does the homepage display?",
                    a: "The homepage displays a collection of the latest articles, along with featured or popular content selected for users."
                },
                {
                    q: "How is the displayed content selected?",
                    a: "Content is displayed based on recent updates or user engagement such as views and likes."
                },
                {
                    q: "Why does the content change from time to time?",
                    a: "Because the website is continuously updated with new articles, and content ترتيب may change based on engagement or updates."
                }
            ]
        },

        categories: {
            title: "Categories",
            icon: "bi-folder",
            color: "warning",
            items: [{
                    q: "How can I browse categories?",
                    a: "You can go to the categories section and select the category that interests you to view all related articles."
                },
                {
                    q: "Why do some categories not contain content?",
                    a: "The category may be new or currently has no published articles."
                },
                {
                    q: "How can I find content within a specific category?",
                    a: "After entering the category, all related articles will be displayed and you can browse them easily."
                }
            ]
        },

        tags: {
            title: "Tags",
            icon: "bi-tags",
            color: "info",
            items: [{
                    q: "What are tags?",
                    a: "Tags are keywords used to link articles to specific topics, making them easier to find."
                },
                {
                    q: "How can I use tags for searching?",
                    a: "You can click on any tag within an article to view all articles related to the same topic."
                },
                {
                    q: "What is the difference between tags and categories?",
                    a: "Categories are used for main content organization, while tags are used to connect related topics in more detail."
                }
            ]
        },

        posts_view: {
            title: "Posts (View & Interaction)",
            icon: "bi-file-text",
            color: "primary",
            items: [{
                    q: "How can I read an article?",
                    a: "You can click on the article title to view it بالكامل with all content and details."
                },
                {
                    q: "How can I like an article?",
                    a: "You can use the like button داخل the article, and your interaction will be recorded مباشرة."
                },
                {
                    q: "How can I save an article?",
                    a: "Use the save button on the article page to access it later."
                },
                {
                    q: "How can I share an article?",
                    a: "You can use the share button to share the article link عبر different social media platforms."
                }
            ]
        },

        comments: {
            title: "Comments",
            icon: "bi-chat-dots",
            color: "secondary",
            items: [{
                    q: "How can I add a comment?",
                    a: "You can write a comment below the article (login required), then submit it to be published مباشرة."
                },
                {
                    q: "Why is my comment not appearing?",
                    a: "This may happen due to a connection issue or not being logged in. Make sure to refresh the page and try again."
                },
                {
                    q: "Can I edit or delete my comment?",
                    a: "You can delete your comment from the comment settings button. Editing may not be available depending on the system."
                },
                {
                    q: "How can I like or dislike a comment?",
                    a: "You can use the interaction buttons next to each comment."
                },
                {
                    q: "How can I report an inappropriate comment?",
                    a: "You can click the settings button next to the comment to send a report to الإدارة."
                },
                {
                    q: "What happens after reporting a comment?",
                    a: "The report will be reviewed by الإدارة, and appropriate action will be taken such as deleting the comment or ignoring the report."
                }
            ]
        },

        author: {
            title: "Author & Follow",
            icon: "bi-person",
            color: "dark",
            items: [{
                    q: "Who is the article author?",
                    a: "The author is an admin from the management team who wrote and published the article, and their name is displayed on the article page."
                },
                {
                    q: "How can I follow an author?",
                    a: "You can follow the author using the follow button below the post to receive their new content."
                },
                {
                    q: "Why don’t I see new content from the author?",
                    a: "The author may not have published new content recently."
                }
            ]
        },

        technical: {
            title: "Technical Issues",
            icon: "bi-tools",
            color: "danger",
            items: [{
                    q: "The website is not working properly. What should I do?",
                    a: "Try refreshing the page or checking your internet connection. You can also try using a different browser."
                },
                {
                    q: "Why is the website slow?",
                    a: "This may be due to your internet speed or high server load."
                },
                {
                    q: "Does the website work on mobile?",
                    a: "Yes, the website is designed to work on different devices and screen sizes."
                }
            ]
        },

        privacy: {
            title: "Privacy & Security",
            icon: "bi-shield-lock",
            color: "success",
            items: [{
                    q: "Is my data secure?",
                    a: "User data is handled according to security standards and is only used within the scope of the service."
                },
                {
                    q: "How is my email used?",
                    a: "Your email is used for login, notifications, and important messages only."
                },
                {
                    q: "Is my data shared with third parties?",
                    a: "Your data is not shared with any external party without your permission."
                }
            ]
        },

        contact: {
            title: "Contact & Support",
            icon: "bi-envelope",
            color: "primary",
            items: [{
                    q: "How can I contact support?",
                    a: "You can send a message directly to the support team through the 'Contact Us' page."
                },
                {
                    q: "When will I receive a response?",
                    a: "Responses are provided as soon as possible depending on message volume."
                },
                {
                    q: "Why haven’t I received a reply?",
                    a: "There may be a delay due to a high number of requests. This is temporary, and you will be contacted as soon as possible."
                }
            ]
        }
    };
</script>
<script src="{{ asset('assets/js/help.js') }}"></script>
@endsection
