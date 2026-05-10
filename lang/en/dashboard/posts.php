<?php 

/*
|--------------------------------------------------------------------------
| Post Management Language Lines
|--------------------------------------------------------------------------
|
| The following language lines are used for creating, updating, listing,
| and viewing posts in the dashboard. They include labels, placeholders,
| action messages, statuses, and roles for administrators managing posts.
| These lines are designed to work for both English and Arabic versions.
|
*/

return [
    'create-post' => [
        'create_post_title' => 'Create a post',
        'english' => 'English',
        'arabic' => 'Arabic',
        'post_name' => 'Post name in English',
        'post_name_ar' => 'Post name in Arabic',
        'short_description' => 'Short description in English',
        'short_description_ar' => 'Short description in Arabic',
        'add_description' => 'Add description',
        'add_description_ar' => 'Add description',
        'post_body' => 'Post body',
        'add_blog_image' => 'Add blog image',
        'note_image' => 'Note: Only JPG, JPEG and PNG. Our suggested dimensions are 600px * 450px. Larger image will be cropped to 3:2 to fit our thumbnails/previews.',
        'tags' => 'Tags',
        'delete' => 'delete',
        'type_and_enter' => 'Type and Enter',
        'tags_note' => 'Maximum of 14 keywords. Keywords should all be in lowercase and separated by commas.',
        'category' => 'Category',
        'publish_directly' => 'The post was published directly on the blog.',
        'view_in_header' => 'View post in header slider.'
    ],

    'post-list' => [
        'post_list' => 'Post List',
        'search' => 'Search',
        'sort_by' => 'Sort by',
        'newest' => 'Newest',
        'oldest' => 'Oldest',
        'post_name' => 'Post Name',
        'author_name' => 'Author Name',
        'published_date' => 'Published Date',
        'category' => 'Category',
        'status' => 'Status',
        'action' => 'Action',
        'post-status' => [
            'live' => 'Live',
            'draft' => 'Draft',
        ],
        'edit' => 'Edit',
        'delete' => 'Delete',
        'delete_header' => 'Delete Post',
        'delete_message' => 'Are you sure about the decision to delete the post titled',
        'no_posts' => 'There are no posts here.'
    ],

    'post-single' => [
        'views' => 'Views',
        'comments_title' => ':count comments',
        'comments_report' => 'Report',
        'comments_delete_ban' => 'Ban',
        'share_title' => 'Share this article',
        'admin-roles' => [
            'owner' => 'Owner',
            'admin' => 'Administrator',
            'writer' => 'Author',
            'request' => 'Request',
            'owner-title' => ' of the Back Tales blog',
            'admin-writer-title' => ' at the Back Tales blog',
            'request-title' => ' in progress'
        ],
        'comments'        => 'comments',
        'be_the_first'    => 'Be the first to comment on this post',
        'no_comments_yet' => 'There are no comments yet. Share your thoughts and start the conversation',
    ],

    'update-post' => [
        'edit_post' => 'Edit a post',
        'create_post' => 'Create a post',
        'english' => 'English',
        'arabic' => 'Arabic',
        'post_name' => 'Post name in english',
        'post_name_ar' => 'Post name in arabic',
        'short_description' => 'Short description in english',
        'short_description_ar' => 'Short description in arabic',
        'add_description' => 'Add description',
        'post_body' => 'Post body',
        'edit_image' => 'Edit blog image',
        'image_alt' => 'Post image',
        'note' => 'Note',
        'image_note' => 'Only :formats. Our suggested dimensions are :width * :height. Larger image will be cropped to :ratio to fit our thumbnails/previews.',
        'tags_label' => 'Tags',
        'tags_placeholder' => 'Type and Enter',
        'delete_tag' => 'delete',
        'tags_note' => 'Maximum of 14 keywords. Keywords should all be in lowercase and separated by commas.',
        'category_label' => 'Category',
        'status_label' => 'The post was published directly on the blog.',
        'show_in_header_label' => 'View post in header slider.',
    ]
];