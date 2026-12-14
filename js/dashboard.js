var $tabs;
var $statusTable;
var $membershipTable;
var $volunteerTable;
var $contributionTable;

jQuery(document).ready(function($) {
    const currentPath = window.location.pathname;
    const hash = window.location.hash;

    if (currentPath === '/dashboard/') {
        $tabs = $('#archreactor-dashboard').tabs({
            // Triggered every time a new tab is activated
            activate: function(event, ui) {
                // ui.newTab is the list item (<li>), ui.newTab.find('a') gets the anchor
                var hash = ui.newTab.find('a').attr('href');
                
                // Update the URL hash without triggering a page jump
                if (history.pushState) {
                    history.pushState(null, null, hash);
                } else {
                    window.location.hash = hash; // Fallback for very old browsers
                }
                activateTabByHash(hash); // Call the function to handle tab activation
            }
        });

        $('#membershipstatus').addClass("cell-border").addClass("compact").addClass("stripe");
        $statusTable = $('#membershipstatus').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            layout: {
                bottomStart: null,
            },
            columns: [
                { title: 'Item' },
                { title: 'Status' },
            ],
        });
        $('#membershiprow').addClass("cell-border").addClass("compact").addClass("stripe");
        $membershipTable = $('#membershiprow').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            layout: {
                bottomStart: null,
            },
        });
        $('#volunteerhours').addClass("cell-border").addClass("compact").addClass("stripe");
        $volunteerTable = $('#volunteerhours').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            layout: {
                bottomStart: null,
            },
        });
        $('#membercontrib').addClass("cell-border").addClass("compact").addClass("stripe");
        $contributionTable = $('#membercontrib').DataTable({
            paging: false,
            searching: false,
            ordering: false,
            layout: {
                bottomStart: null,
            },
        });

        if (hash) {
            activateTabByHash(hash);
        }

        $(window).on('hashchange', function() {
            var hash = window.location.hash;
            if (hash) {
                activateTabByHash(hash);
            }
        });
    }

    function activateTabByHash(hash) {
        var index = $tabs.find('a[href="' + hash + '"]').parent().index();
        if (index !== -1) {
            $tabs.tabs("option", "active", index);
            // switch(hash) {
            //     case "#active":
            //         archreactor_roster_active();
            //         break;
            //     case "#expired":
            //         archreactor_roster_expired();
            //         break;
            //     case "#grace":
            //         archreactor_roster_grace();
            //         break;
            //     case "#new":
            //         archreactor_roster_newmem();
            //         break;
            //     case '#rfid':
            //         archreactor_roster_rfid();
            //         break;

            // }
        }
    }

});
