<?php

/*
|--------------------------------------------------------------------------
| Dashboard & Search Page Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used in the admin dashboard and search
| pages. They include labels, stats, post details, user info, and
| status indicators. Customize these to match your application's UI.
|
*/

return [
    'dashboard' => [
        'post_views' => 'Post views',
        'posts' => 'Posts',
        'likes' => 'Likes',
        'users' => 'Users',
        'traffic_stats' => 'Traffic stats',
        'latest_post' => 'Latest post',
        'highest_rated_comments' => 'Highest Rated Comments',
        'post_image_alt' => 'Post image',
        'user_avatar' => 'User avatar',
        'by' => 'by',
        'total_views' => 'Total Views'
    ],

    'search-page' => [
        'search_results_for' => 'Search results for',
        'result_found' => 'result found',
        'posts' => 'Posts',
        'post_name' => 'Post Name',
        'author_name' => 'Author Name',
        'published_date' => 'Published Date',
        'category' => 'Category',
        'status' => 'Status',
        'categories' => 'Categories',
        'total_posts' => 'Total posts',
        'admins' => 'Admins',
        'admin' => 'Admin',
        'join_date' => 'Join date',
        'email' => 'Email',
        'role' => 'Role',
        'users' => 'Users',
        'user' => 'User',
        'reports' => 'Reports',
        'avatar' => 'Avatar',
        'no_results_found' => 'No search results were found in this data.',
        'admin-roles' => [
            'owner' => 'Owner',
            'admin' => 'Administrator',
            'writer' => 'Author',
            'request' => 'Request', 
        ],
        'admin-status' => [
            'active' => 'Active',
            'suspended' => 'Suspended',
        ],
        'post-status' => [
            'live' => 'Live',
            'draft' => 'Draft',
        ]
    ],
    
    'reports' => [
        'page_title'                => 'User Reports | Dashboard',
        'page_description'          => 'Generate and review detailed system reports, monitor performance metrics, and analyze data logs.',
        'management_title'          => 'Reports Management',
        'management_description'    => 'Review and manage user reports on comments. You can take actions such as ignoring reports, banning users, or removing inappropriate content to maintain community standards.',
        'reports'                   => 'Reports',
        'reported_at'               => 'Reported at',
        'reason'                    => 'Reason',
        'modal_ignore_msg'          => 'Are you sure you will ignore the report submitted by the user',
        'modal_ignore_header'       => 'Ignore the report',
        'modal_ignore_btn'          => 'Ignore',
        'ignore'                    => 'Ignore',
        'loading'                   => 'loading ...',
        'ban'                       => 'Ban',
        'unban'                     => 'Unban',
        'modal_delete_msg'          => 'Are you sure you deleted the comment by user',
        'modal_delete_header'       => 'Delete comment',
        'modal_delete_btn'          => 'Delete',
        'delete'                    => 'Delete',
        'no_reports_found'          => 'No Reports Found',
        'no_reports_desc'           => 'Great job! There are currently no reported comments. Everything looks clean and under control.',
        'offensive'                 => 'Offensive or abusive language',
        'hate_speech'               => 'Hate speech or harassment',
        'spam'                      => 'Spam or advertising',
        'misinformation'            => 'False or misleading information',
        'threats'                   => 'Threats or violence',
        'sexual_content'            => 'Sexual or inappropriate content',
        'impersonation'             => 'Impersonation or fake identity',
        'privacy'                   => 'Sharing personal or private information',
        'copyright'                 => 'Copyright infringement',
        'other'                     => 'Other (not listed)',
        'comment_not_found_title'   => 'Not Found',
        'comment_not_found_msg'     => 'This comment is missing; it may have been deleted already.',
        'comment_deleted_title'     => 'Deleted Successfully',
        'comment_deleted_msg'       => 'The comment has been removed.',
        'server_error_title'        => 'Server Error',
        'comment_delete_error_msg'  => 'Could not delete the comment. Please try again later.',
        'report_not_found_title'    => 'Report Not Found',
        'report_not_found_msg'      => 'This report does not exist; it may have been handled already.',
        'report_ignored_title'      => 'Report Ignored',
        'report_ignored_msg'        => 'The report has been dismissed successfully.',
        'report_ignore_error_msg'   => 'Could not ignore the report. Please try again later.',
    ],
    
    'contact-inbox' => [
        'page_title'              => 'Contact Inbox | Dashboard',
        'page_description'        => 'Monitor incoming messages, manage user inquiries, and track communication status and replies.',
        'incoming_messages'       => 'Incoming Messages',
        'no_messages_yet'         => 'No messages yet',
        'no_messages_desc'        => "You don't have any incoming messages right now.",
        'modal_delete_all_msg'    => 'Are you sure you deleted all the messages you replied to?',
        'modal_delete_all_header' => 'Delete all messages',
        'modal_delete_btn'        => 'Delete',
        'delete_replied_messages' => 'Delete replied messages',
        'status_new'              => 'new',
        'status_replied'          => 'replied',
        'messages'                => 'Messages',
        'message_actions'         => 'Message Actions',
        'message_actions_desc'    => 'You can reply to this message through email or ignore it for now.',
        'confirm_reply'           => 'Confirm reply',
        'replying'                => 'Replying ...',
        'reply_by_email'          => 'Reply by Email',
        'modal_delete_ban_msg'    => 'Are you sure you want to delete this message and block this user?',
        'modal_delete_msg'        => 'Are you sure you want to delete this message?',
        'modal_delete_header'     => 'Delete Message',
        'delete_and_ban'          => 'Delete and ban',
        'delete'                  => 'Delete',
        'select_message'          => 'Select a message',
        'select_message_desc'     => 'Choose a conversation from the list to view its details here.',
        'loading_message'         => 'Loading message...',
        'msg_not_found_title'     => 'Message is not found',
        'msg_not_found_desc'      => 'This message is missing; it may have been deleted. Please reload the page.',
        'msg_replied_title'       => 'He replied',
        'msg_replied_desc'        => 'This message has been answered by another admin.',
        'email_greeting'          => 'Hello :name',
        'email_thank_you'         => 'Thank you for contacting us.',
        'email_write_reply'       => '[Write your reply here]',
        'email_original_msg'      => 'Original Message',
        'email_best_regards'      => 'Best regards',
        'email_support_team'      => 'Support Team',
    ],

    'help' => [
        'page_title'       => 'Help | Dashboard',
        'page_description' => 'Access documentation, FAQs, and system guides to help you navigate and manage your administrative tools effectively.',
        'help_center'      => 'Help Center',
        'help_center_desc' => 'Your comprehensive guide to managing your dashboard and content efficiently. Find answers, explore guides, and get the support you need instantly.',
        'help_topics'      => 'Help Topics',
        'select_category'  => 'Select a category above',

        // General
        'general_title'    => 'General',
        'general_q1'       => 'What is the purpose of the dashboard?',
        'general_a1'       => 'The dashboard allows you to monitor views, likes, and posts, as well as track user activity and overall platform performance.',
        'general_q2'       => 'What is the difference between writer, admin, and owner?',
        'general_a2'       => 'A writer can create and edit their own posts only. An admin can manage reports, users, and categories in addition to writer capabilities. The owner has full system access, including managing admins and assigning permissions.',
        'general_q3'       => 'Why can’t I access certain pages?',
        'general_a3'       => 'Access is restricted based on your role. If you need access, you can request additional permissions from the owner.',

        // Posts
        'posts_title'      => 'Posts',
        'posts_q1'         => 'How can I create a new post?',
        'posts_a1'         => "Go to the Posts page and click on 'Add New Post', or access it from the navigation bar under Posts.",
        'posts_q2'         => 'How can I upload an image?',
        'posts_a2'         => 'While creating a post, click the image upload button and select an image with the required dimensions to proceed.',
        'posts_q3'         => 'How can I edit a post?',
        'posts_a3'         => 'Go to the Posts page and click the edit button. Note: You can only edit your own posts.',
        'posts_q4'         => 'How can I delete a post?',
        'posts_a4'         => 'Go to the Posts page and click the delete button. Note: You can only delete your own posts.',
        'posts_q5'         => 'Why is my post not visible after publishing?',
        'posts_a5'         => "Only posts with 'live' status appear on the website. Make sure your post is not set to 'draft' and update its status to 'live'.",
        'posts_q6'         => 'Can I save a post as a draft?',
        'posts_a6'         => "Yes, you can save it as a draft, but it will not appear on the website until it is set to 'live'.",
        'posts_q7'         => 'How are posts ordered on the website?',
        'posts_a7'         => 'Post ordering varies by section, but priority is generally given to posts with higher engagement and views.',
        'posts_q8'         => 'Are views counted automatically?',
        'posts_a8'         => 'Yes, views are tracked automatically, even for visitors who are not logged in.',

        // Categories
        'categories_title' => 'Categories',
        'categories_q1'    => 'How can I create a new category?',
        'categories_a1'    => "Go to the Posts section in the navbar, select Categories, then click 'Add Category'. Note: You cannot create a category named 'Author' as it is a default system category.",
        'categories_q2'    => 'Can I edit a category name?',
        'categories_a2'    => "Yes, if you have permission and the category is not the default 'Author' category.",
        'categories_q3'    => 'What happens when a category is deleted?',
        'categories_a3'    => "All posts under that category will be reassigned to the default 'Author' category.",
        'categories_q4'    => 'How are categories ordered on the website?',
        'categories_a4'    => 'Categories are ordered based on the number of posts they contain.',

        // Users
        'users_title'      => 'Users',
        'users_q1'         => 'How can I view users?',
        'users_a1'         => 'From the Users page, click on any user to view their profile and details.',
        'users_q2'         => 'How can I ban a user?',
        'users_a2'         => 'You can ban a user from the Users page or directly from a report if the user is involved.',
        'users_q3'         => 'Can I edit user information?',
        'users_a3'         => 'No, user data is private and can only be modified by the user themselves.',
        'users_q4'         => 'What happens when a user is deleted?',
        'users_a4'         => 'All their comments, interactions, and subscriptions will be permanently removed from the database.',

        // Subscribers
        'subscribers_title' => 'Subscribers',
        'subscribers_q1'    => 'How can I view subscribers?',
        'subscribers_a1'    => 'Go to the Users section in the navbar, then open the Email Subscribers page.',
        'subscribers_q2'    => 'How can I delete a subscriber?',
        'subscribers_a2'    => 'On the Email Subscribers page, you can remove any email using the delete button.',
        'subscribers_q3'    => 'Is duplicate email submission prevented?',
        'subscribers_a3'    => 'Yes, the system automatically prevents duplicate email subscriptions.',

        // Contact
        'contact_title'    => 'Contact',
        'contact_q1'       => 'How can I view messages?',
        'contact_a1'       => 'Click on notifications in the navbar to see recent messages, then navigate to the inbox page.',
        'contact_q2'       => 'How can I reply to a message?',
        'contact_a2'       => 'You can reply via the official Gmail interface, then confirm the reply in the dashboard, or take action such as deleting or banning the sender.',
        'contact_q3'       => 'How can I delete a message?',
        'contact_a3'       => 'Messages can only be deleted after being handled. You can either reply and confirm or delete and ban the sender if unresolved.',
        'contact_q4'       => 'How can I ban a sender (IP)?',
        'contact_a4'       => 'When viewing a message, you can choose to ban the sender’s IP directly while handling the message.',

        // Notifications
        'notifications_title' => 'Notifications',
        'notifications_q1'    => 'How do notifications work?',
        'notifications_a1'    => 'Notifications deliver updates about reports and user messages to all admins with the appropriate permissions.',
        'notifications_q2'    => 'Are notifications updated automatically?',
        'notifications_a2'    => 'Yes, notifications update in real-time. Actions taken by one admin are reflected for others instantly.',

        // Reports
        'reports_title'    => 'Reports',
        'reports_q1'       => 'What are reports in the system?',
        'reports_a1'       => 'Reports are submitted by users to flag inappropriate or misleading comments for review.',
        'reports_q2'       => 'Where can I view all reports?',
        'reports_a2'       => 'Click on the notifications icon in the navbar to see report counts and navigate to the reports page.',
        'reports_q3'       => 'How should I handle a report?',
        'reports_a3'       => 'If the comment violates guidelines, you can delete it or ban the user. Otherwise, you may ignore the report.',
        'reports_q4'       => 'When should I take action on a report?',
        'reports_a4'       => 'Action should be taken when content violates community standards or harms platform integrity.',
        'reports_q5'       => 'When can a report be ignored?',
        'reports_a5'       => 'If the report is invalid or submitted by mistake and the content is appropriate.',
        'reports_q6'       => 'What actions can be taken after reviewing a report?',
        'reports_a6'       => 'You can delete the comment, ban the comment author, or ignore the report.',

        // Permissions
        'permissions_title' => 'Permissions',
        'permissions_q1'    => 'What permissions are available for each role?',
        'permissions_a1'    => 'Writers can manage their own posts only. Admins can manage users, reports, messages, and categories. Owners have full system control, including managing admins and assigning roles.',
        'permissions_q2'    => 'How is access to pages restricted?',
        'permissions_a2'    => 'Access is restricted based on your assigned role and permissions within the system.',
        'permissions_q3'    => 'Why can’t I perform certain actions?',
        'permissions_a3'    => 'This depends on the system structure and the permissions assigned to your account by the owner.',

        // Web
        'web_title'        => 'Web Control',
        'web_q1'           => 'How can I control homepage content?',
        'web_a1'           => 'The homepage is structured with fixed sections. Posts are automatically assigned based on their category and relevance.',
        'web_q2'           => 'How are posts selected for the homepage header?',
        'web_a2'           => "Edit the post and enable the 'Show in Header' option, then save your changes.",
        'web_q3'           => 'How can I show or hide sections?',
        'web_a3'           => 'Go to Home Settings from the navbar and toggle sections on or off, then save changes.',
        'web_q4'           => 'How can I edit the footer?',
        'web_a4'           => 'Go to Web Settings from the navbar, update the footer description field, and save changes.',
        'web_q5'           => 'Why don’t changes appear immediately?',
        'web_a5'           => 'Some data is cached to improve performance. Changes will appear for new users immediately and for you after a short time.',
    ],

    'privacy' => [
        'page_title'       => 'Privacy Policy | Dashboard',
        'page_description' => 'Review and manage the system privacy policy, data handling practices, and user information protection standards.',
        'header_title'     => 'Privacy Policy',
        'header_desc'      => 'Learn how we collect, use, and protect your data.',

        'section_1_title'  => '1. Administrative Data Access',
        'section_1_desc'   => 'Administrators may have access to user-related data, including account information, interaction data, and submitted content. This access is granted strictly for operational purposes such as moderation, support, and system management.',

        'section_2_title'  => '2. Data Handling Responsibilities',
        'section_2_desc'   => 'All accessed data must be handled with the highest level of confidentiality. Administrators are strictly prohibited from copying, sharing, exporting, or otherwise misusing user data outside the scope of their authorized duties or without explicit approval. Any use of such data must be directly related to legitimate platform operations and fully compliant with established privacy standards.',

        'section_3_title'  => '3. Data Usage Within the System',
        'section_3_desc'   => 'Administrative actions involving user data include reviewing reports, moderating comments, managing accounts, and analyzing system activity. These operations are essential to maintain platform quality, enforce policies, and improve user experience.',

        'section_4_title'  => '4. Security Measures',
        'section_4_desc'   => 'The system implements authentication controls, role-based access, and secure session management to ensure that only authorized administrators can access sensitive data. Administrators are expected to follow best practices such as using strong passwords and avoiding access from untrusted devices.',

        'section_5_title'  => '5. Activity Logging',
        'section_5_desc'   => 'Administrative activities may be logged for monitoring and auditing purposes. These logs help ensure accountability, detect suspicious behavior, and maintain transparency within the system.',

        'section_6_title'  => '6. Data Protection & Compliance',
        'section_6_desc'   => 'The platform implements appropriate technical and organizational measures to safeguard stored data. Administrators are required to adhere to all applicable data protection practices and must ensure that user privacy is respected in all operations performed within the system.',

        'section_7_title'  => '7. Policy Updates',
        'section_7_desc'   => 'This policy may be updated periodically to reflect changes in system functionality or regulatory requirements. Administrators are responsible for staying informed about updates and adhering to the latest version of the policy.',
    ],

    'terms' => [
        'page_title'       => 'Terms & Conditions | Dashboard',
        'page_description' => 'Review the terms of service, user agreements, and legal guidelines governing the use of the administrative system.',
        'header_title'     => 'Terms & Conditions',
        'header_desc'      => 'Understand the rules and guidelines for using our platform.',

        'section_1_title'  => '1. Scope of Use',
        'section_1_desc'   => 'This Admin Dashboard is provided exclusively for authorized personnel to manage platform content, users, and system operations. Access is restricted based on assigned roles and permissions. By accessing this dashboard, you agree to use it solely for legitimate administrative purposes and in accordance with internal policies and system guidelines.',

        'section_2_title'  => '2. Access Control & Responsibilities',
        'section_2_desc'   => 'Administrators are responsible for safeguarding the confidentiality of their login credentials and are fully accountable for all activities performed under their accounts. Any form of unauthorized access, credential sharing, or misuse of administrative privileges is strictly prohibited. Administrators must operate strictly within the scope of their assigned roles and permissions and must not exceed the authority granted to them.',

        'section_3_title'  => '3. Content Management',
        'section_3_desc'   => 'Administrators have the ability to create, update, and delete content including posts, categories, and user-generated data. All actions must align with platform standards and content policies. Any modification or removal of content should be justified and performed responsibly to maintain content integrity and user trust.',

        'section_4_title'  => '4. User & Interaction Management',
        'section_4_desc'   => 'The dashboard provides tools to manage users, comments, reports, and interactions. Administrators are expected to review reports objectively, handle violations fairly, and take appropriate actions such as moderation, restriction, or account suspension when necessary. Abuse of moderation tools or biased decision-making is not permitted.',

        'section_5_title'  => '5. System Integrity',
        'section_5_desc'   => 'Administrators must refrain from performing any actions that could compromise system stability, data integrity, or application performance. This includes, but is not limited to, unauthorized data manipulation, bypassing established system logic, or executing operations outside the intended scope and normal operational framework of the system.',

        'section_6_title'  => '6. Accountability & Monitoring',
        'section_6_desc'   => 'All administrative actions may be logged and monitored for security and auditing purposes. Administrators acknowledge that their activities can be reviewed to ensure compliance with policies and to investigate any misuse or abnormal behavior.',

        'section_7_title'  => '7. Enforcement',
        'section_7_desc'   => 'Violations of these terms may result in immediate suspension or termination of administrative access, along with further actions depending on the severity of the violation. The platform reserves the right to enforce these terms without prior notice to protect system integrity and user safety.',
    ]
];