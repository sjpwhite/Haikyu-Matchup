
const liberoDiv = document.getElementById("liberoPosition");
const libImage = liberoDiv.children[0];

let liberoSpot = false;

function addCharacter(event) {
    const newImage = event.currentTarget.children[0].src;
    const charID = event.currentTarget.id;
    const selectedPlayers = document.querySelectorAll('#teamForm input');
    fetch(`/includes/getCHARdata.php?char_id=${charID}`)
    .then(response => response.json())
    .then(data => {
        for (const player of selectedPlayers) {
            if (player.value === charID) {
                console.log("That player is already on the team!");
                return
            }
        }
        if (data['position'] === 'Libero') {
            if (!liberoSpot) {
                libImage.src = newImage;
                liberoSpot = true;
                document.getElementById("char6").value = charID;
            } else {
                console.log("Libero spot already taken!");
                return;
            }
        } else {
            for(let i = 0; i < 6; i++) {
                if(document.getElementById(`spot${i}`).dataset.checked === "false") {
                    document.getElementById(`spot${i}`).children[0].src = newImage;
                    document.getElementById(`spot${i}`).dataset.checked = "true";
                    document.getElementById(`char${i}`).value = charID;
                    return;
                }
            }
        console.log("Court is full!");
        }
    })
    .catch(error => {
        console.log("Failed to retrieve character: ", error);
    })
}

function removeCharacter(event) {
    if (event.currentTarget.id === 'liberoPosition') {
        if (liberoSpot) {
            liberoSpot = false;
            libImage.src = '';
            document.getElementById("char6").value = '';
        } else {
            console.log("Libero spot is still free!");
            return;
        }
    } else {
        if (event.currentTarget.dataset.checked === "false") {
            console.log("Spot is free!")
            return;
        } else {
            event.currentTarget.dataset.checked = "false";
            event.currentTarget.children[0].src = '';
            document.getElementById(`char` + event.currentTarget.id[4]).value = "";
        }}
}

document.querySelectorAll('.charIcon').forEach(button => {
    button.addEventListener('click', addCharacter);
});

document.querySelectorAll('.playerSector').forEach(character => {
    character.addEventListener('click', removeCharacter);
});