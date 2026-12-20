/*File: js/app.js
 * Purpose: Powers the "no page refresh" requirement.
 *   - loadPage(): fetches HTML from api/ and puts it in #main
 *   - click handler: nav links, contact buttons, logout
 *   - submit handler: sends any form with data-ajax using fetch and shows the success or error message
 */

jQuery().ready(function() {
    loadPage("login");
})

/* Page Handling */

function loadPage(page) {
    var sidebar = jQuery("#navigation-container");
    var login = jQuery("#login-view");
    var app = jQuery("#app-view")
    const pages = [sidebar, login, app];
    pages.forEach(p => p.hide())
    
    if (page == "login") {
        login.show();
    }
    else {
        sidebar.show();
        fetch("api/" + page, {method: "get"}).then(response => response.json()).then(json => {
            if (json["success"] != null && json["success"]) {
                app.show();
                if (json["html"] != null) {
                    app.html(json["html"]);
                }
            }
            else {
                loadPage("login");
            }
        })
    }
}

/* Login Page */

function onSubmit_Login(event) {
    event.preventDefault();

    var loginMessage = document.querySelector("#login-message");

    var form = new FormData(event.target);
    fetch(event.target.action, {method:"post", body:form}).then(response => response.json()).then(json => {
        loginMessage.textContent = ""

        if (json["message"] != null) {
            loginMessage.textContent = json["message"]
        }

        if (json["success"] != null) {
            loadPage(json["success"] ? "dashboard.php" : "login");
            event.target.reset();
        }
    }).catch(function(response) {
        alert("Issue with accessing login details.")
    });
}
function onClick_Logout(event) {
    fetch("api/logout.php");
    loadPage("login");
}

/* Dashboard */
function onClick_dashboard_filter(event) {
    var recordsQuery = jQuery("#dashboard-table tr");
    recordsQuery.hide();
    var allRecords = recordsQuery.get();

    var filterBy = event.target.textContent.toLowerCase();
    allRecords.forEach(r => {
        var record = jQuery(r);
        var divisions = record.find("td").get();

        if (record.find("th")[0] != null) {
            record.show();
        }
        else if (divisions.length > 4) {
            switch (filterBy) {
                case "all":
                    record.show();
                break;

                case "sales lead":
                    if (divisions[3].textContent == "SALES LEAD") {
                        record.show();
                    }
                break;

                case "support":
                    if (divisions[3].textContent == "SUPPORT") {
                        record.show();
                    }
                break;

                case "assigned to me":
                    if (divisions[5].textContent == "1") {
                        record.show();
                    }
                break;
            }
        }
    })
}