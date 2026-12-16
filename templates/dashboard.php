<?php
/**
 * Dynamic Template for Virtual Page
 * Feel free to include PHP variables or logic here.
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

?>


<!-- wp:group {"align":"wide"} -->
<div class="wp-block-group alignwide">
    <!-- wp:paragraph -->
    <div id="archreactor-dashboard">
        <ul>
            <li><a href="#main">Main</a></li>
            <li><a href="#membership">Membership</a></li>
            <li><a href="#volunteers">Volunteer</a></li>
        </ul>

        <div id="main">
            <!-- wp:html -->
                <p>The space is <img src="https://notify.archreactor.org/img.php" alt="" style="width: 60px;margin-bottom: -3px;margin-left: 2px;"/></p>
            <!-- /wp:html -->
            <div style="display: flex; gap: 20px;">
                <?php print(ArchReactorMembership::render_status()); ?>
            </div>
            <ul>
                <li><a href="https://webhooks.archreactor.org/membership-signup">Signup/Renew Membership via Paypal (Paypal account not required)</a></li>
                <li><a href="https://www.paypal.com/myaccount/autopay/">Cancel and manage your Membership Subscription at PayPal</a></li>
                <li><a href="https://docs.google.com/document/d/164ZP4ire7HKrEFKqqGgsG6_H6SIEvjaCYJNb7r3Q9rQ/edit?usp=sharing" target="_blank" rel="noreferrer noopener nofollow">Member Orientation Document</a></li>
                <li><a href="/members/directory" data-type="page">Member Directory</a></li>
                <li><a href="/profile/" data-type="page">Your Directory Profile</a></li>
                <li><a href="/members/address" data-type="link">Update Name and Mailing Address</a></li>
                <li><a href="/members/volunteer-time-reporting">Report new volunteer hours</a></li>
                <li><a href="/cleaning-lottery/">Cleaning Lottery</a></li>
            </ul>
        </div>

        <div id="membership">
            <div style="display: flex; gap: 20px;">
                <?php print(ArchReactorMembership::render_membership()); ?>
            </div>
            <ul>
                <li><a href="https://webhooks.archreactor.org/membership-signup">Signup/Renew Membership via Paypal (Paypal account not required)</a></li>
                <li><a href="https://www.paypal.com/myaccount/autopay/">Cancel and manage your Membership Subscription at PayPal</a></li>
            </ul>

            <div style="display: flex; gap: 20px;">
                <?php print(ArchReactorMembership::render_contrib()); ?>
            </div>
        </div>

        <div id="volunteers">
            <div style="display: flex; gap: 20px;">
                <?php print(ArchReactorMembership::render_hours()); ?>
            </div>
            <a href="/members/volunteer-time-reporting">Report new volunteer hours</a>
        </div>

    <!-- /wp:paragraph -->
</div>
<!-- /wp:group -->

<!-- wp:html -->
<style>
    .civicrm-ux-membership > thead > tr > th {
        background: #f8f4ee;
        border-bottom: 3px solid #ccc;
        white-space: nowrap;
    }

    .civicrm-ux-membership > tbody > tr > th {
        text-align: left;
        white-space: nowrap;
    }

    .civicrm-ux-membership th, .civicrm-ux-membership td, .civicrm-ux-membership caption {
        padding: 4px 10px 4px 5px;
    }

    /* 1. Force the main tabs container to expand past the screen width */
    .ui-tabs {
        display: inline-block;
        min-width: 100%; /* Ensures it still looks normal if there are few tabs */
    }

    /* 2. Keep the tab list on a single line and remove its internal scrollbar */
    .ui-tabs .ui-tabs-nav {
        white-space: nowrap;
        overflow: visible; /* Prevents an internal container scrollbar */
    }

    /* 3. Convert floats to inline-blocks so they respect 'nowrap' */
    .ui-tabs .ui-tabs-nav li {
        display: inline-block;
        float: none;
        vertical-align: bottom;
    }
</style>

<!-- /wp:html -->
