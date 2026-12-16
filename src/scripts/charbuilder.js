const leftArrow = document.getElementById('leftArrow');
const rightArrow = document.getElementById('rightArrow');

const submit = document.getElementById('submit');
const reset = document.getElementById('reset');
const randomize = document.getElementById('random');

let buttonState = 0;

const charImage = document.getElementById('charImage');
const imagePreview = document.getElementById('imagePreview');

function switchButtons(event) {
    if (event.currentTarget.id === 'rightArrow') {
        switch(buttonState) {
            case 0:
                submit.hidden = true;
                reset.hidden = false;
                leftArrow.hidden = false;
                buttonState = 1;
                break;
            case 1:
                reset.hidden = true;
                randomize.hidden = false;
                rightArrow.hidden = true;
                buttonState = 2;
                break;
            default:
                console.log("Something went wrong");
                break;
        }
    } else if (event.currentTarget.id === 'leftArrow') {
        switch(buttonState) {
            case 2:
                randomize.hidden = true;
                reset.hidden = false;
                rightArrow.hidden = false;
                buttonState = 1;
                break;
            case 1:
                reset.hidden = true;
                submit.hidden = false;
                leftArrow.hidden = true;
                buttonState = 0;
                break;
            default:
                console.log("Something else went wrong");
        }
    } else {
        console.log("Something has gone WRONG!");
    }
}

charImage.addEventListener('change', function() {
    const file = this.files[0];

    if (file) {
        imagePreview.src = URL.createObjectURL(file);
    }
})


leftArrow.addEventListener('click', switchButtons);
rightArrow.addEventListener('click', switchButtons)