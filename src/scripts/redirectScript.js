export function switchPage(event) {
    if (event.currentTarget.id === 'goHome') {
        window.location.href = '/';
    } else {
        window.location.assign(event.currentTarget.dataset.url);
    }
}

let menuState = false;

export function menuButton(event) {
    const menuList = document.getElementById('menuList');
    if (!menuState) {
        menuList.style.display = 'grid';
        menuState = true;
    } else {
        menuList.style.display = 'none';
        menuState = false;
    }
}
document.getElementById('goHome').addEventListener('click', switchPage)
document.getElementById('menuButton').addEventListener('click', menuButton)
document.getElementById('accountButton').addEventListener('click', switchPage)