var page = require('webpage').create();
var system = require('system');
var args = system.args;


var login = args[1];
var password = args[2];
var site = args[3];

console.log(login)
console.log('info@yotstore.com')
console.log(password)
console.log('@a*jcS*4#59Yf')
console.log(site)

/*var login = 'info@yotstore.com'
var password = '@a*jcS*4#59Yf';*/
page.viewportSize = {width: 1920, height: 1080};

function generateError(error) {
    console.log("<error>" + error + "</error>");
    phantom.exit();
}

function openPage() {
    console.log("started " + site);

    page.open(site, function (status) {
        if (status != "success") return generateError("distributor-site section ");

        console.log(status);

        page.onLoadFinished = function (status) {
            /*var signPage = page.evaluate(function () {
                // Перевіряємо наявність елемента за його селектором
                return document.querySelector('input[type=email][name=email]') !== null;
            });

            if (signPage) return generateError("The login or password is not correct for site " + site);
*/
            setTimeout(function(){
                const cookies = [];
                page.render('/var/www/vhosts/itequipmenthub.com/2.png');
                for (var i = 0; i < page.cookies.length; i++) {
                    if (page.cookies[i]["name"] != "session_id") continue;
                    const res = {
                        name: page.cookies[i]["name"],
                        value: page.cookies[i]["value"]
                    }
                    cookies.push(res);
                }

                const json = JSON.stringify(cookies);
                console.log("<result>" + json + "</result>");

                console.log("done");
                phantom.exit();
            }, 1000);
        };

        page.evaluate(function (login, password) {
            document.querySelector('input[type="email"]').value = login;
            document.querySelector('input[type="password"]').value = password;
            document.querySelector('button[type="submit"]').click();
        }, login, password);
    });
}

if (!login || !password) {
    generateError("On getting login and password section - error");
} else {
    openPage();
}
