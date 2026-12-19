/*File: js/app.js
 * Purpose: Powers the "no page refresh" requirement.
 *   - loadPage(): fetches HTML from api/ and puts it in #main
 *   - click handler: nav links, contact buttons, logout
 *   - submit handler: sends any form with data-ajax using fetch and shows the success or error message
 */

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