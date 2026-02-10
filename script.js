document.addEventListener('DOMContentLoaded', (event) => { //to display it altogether
    modal = document.getElementById('modal');
    signInBtn = document.getElementById('signInBtn');
    closeBtn = document.getElementsByClassName('close-btn')[0];

    signInBtn.onclick = function () {
        modal.style.display = 'block';
    }

    closeBtn.onclick = function () {
        modal.style.display = 'none';
    }

    window.onclick = function (event) {
        if (event.target == modal)
            modal.style.display = 'none';

    }
    //for logout
    let logoutBtn = document.getElementById('logoutBtn');

    function setCookie(name, value) {
        document.cookie = name + "=" + value + "; path=/";
    }


    function getCookie(name) {
        let nameEQ = name + "=";
        let ca = document.cookie.split(';');
        for (let i = 0; i < ca.length; i++) {
            let c = ca[i];
            while (c.charAt(0) == ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) == 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    function eraseCookie(name) {
        document.cookie = name + '=; path=/;';
    }

    function checkLoginStatus() {
        let loginStatus = getCookie('loginStatus');
        if (loginStatus === '1') {
            signInBtn.style.display = 'none';
            logoutBtn.style.display = 'inline-block';
        } else {
            signInBtn.style.display = 'inline-block';
            logoutBtn.style.display = 'none';
        }
    }

    document.querySelector('.email-btn').addEventListener('click', function () {
        setCookie('loginStatus', '1');
        modal.style.display = 'none';
        checkLoginStatus();
    });

    logoutBtn.addEventListener('click', function () {
        eraseCookie('loginStatus');
        checkLoginStatus();
    });

    checkLoginStatus();

});
//for the search
function yearRange() {
    let minYear = document.getElementById('yearRangeMin').value;
    let maxYear = document.getElementById('yearRangeMax').value;

    if (parseInt(minYear) > parseInt(maxYear)) {
        let aux = minYear;
        minYear = maxYear;
        maxYear = aux;
    }
    document.getElementById('yearRangeValue').textContent = minYear + ' - ' + maxYear;
}
