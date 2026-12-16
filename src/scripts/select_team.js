const playerSections = document.getElementById("halfCourt").children;
const playerIcons = playerSections.children;

const teamPlayers = document.getElementById("teamPlayers").children;

const courtPlayers = document.getElementById("halfCourt").children;

const teamOutline = document.getElementById("teamInfo");

const teamBanner = document.getElementById("infoBanner")

const teamLogo = document.getElementById("logoAndRating").children[0];

const teamRating = document.getElementById("logoAndRating").children[1];

const teamLocation = document.getElementById("teamLocation").children[0];

const teamLeague = document.getElementById("teamLeague").children[0];

const teamAuthor = document.getElementById("teamAuthor").children[0];

const playerStats = [
    "power", "speed", "receive", "block",
    "jump", "serve", "setting",
    "technique", "game_sense", "stamina"
];


export async function selectTeam(event) {
    const teamID = event.currentTarget.id
    fetch(`/includes/getTEAMdata.php?team_id=${teamID}`)
    .then(response => response.json())
    .then(data => {

        if (!Array.isArray(data) || data.length !== 7) {
            throw new Error("Invalid team roster.");
        }
        const teamStats = data[0];

        teamOutline.style.border = "25px solid " + teamStats['color'];
        teamBanner.style.backgroundColor = teamStats['color'];

        teamBanner.children[0].innerHTML = teamStats['team_name'];
        
        teamLogo.src = '../src/images/team_images/';
        teamLogo.src += (teamStats['team_user_id'] === 2) ?
            'preset/' :
            'custom/';
        teamLogo.src += teamStats['logo'];

        let teamScore = 0;
        let playerScore = 0;
        let playerAverages = [];




        let liberoFound = false;
        let captainFound = false;
        let courtIndex = 0;
        let captainIndex = 1;

        courtPlayers[6].children[0].src = '../src/images/char_images/';
        courtPlayers[6].children[0].src += (teamStats['char_user_id'] === 2) ?
            'preset/' :
            'custom/';

        for(let i = 0; i < 7; i++) {

            playerStats.forEach(stat => {
                playerScore += data[i][stat];
            });
            
            if(data[i]['position'] === 'Libero') {
                playerScore -= (
                    data[i]['power'] +
                    data[i]['block'] +
                    data[i]['jump'] +
                    data[i]['serve']
                );
                playerScore /= 6;
                playerAverages.push(playerScore);
            } else {
                playerScore /= 10;
                playerAverages.push(playerScore);
            }

            playerScore = 0;

            const playerIcon = courtPlayers[courtIndex].children[0];
            const playerName = teamPlayers[captainIndex].children[0];
            const playerTitle = teamPlayers[captainIndex].children[1];

            teamPlayers[i].style.backgroundColor = teamStats['color'];

            playerIcon.src = '../src/images/char_images/';
            playerIcon.src += (data[i]['char_user_id'] === 2) ?
                'preset/' :
                'custom/';

            if (data[i]['position'] === 'Libero') {
                courtPlayers[6].children[0].src += data[i]['image'];
                teamPlayers[6].children[0].innerHTML = data[i]['name'];
            } else if (data[i]['captain'] === 1) {
                teamPlayers[0].children[0].innerHTML = data[i]['name'];
                playerIcon.src += data[i]['image'];
                courtIndex++
            } 
            else {
                playerIcon.src += data[i]['image'];
                playerName.innerHTML = data[i]['name'];
                const newTitle = data[i]['position'].split(" ");
                playerTitle.innerHTML = newTitle[0].toUpperCase();
                courtIndex++
                captainIndex++;
            }
            }

        playerAverages.forEach(score => {
            teamScore += score;
        });

        teamScore /= 7;

        teamRating.innerHTML = teamScore.toFixed(1).toString();

        teamLocation.innerHTML = teamStats['nation'];

        teamLeague.innerHTML = teamStats['league'];

        teamAuthor.innerHTML = "©" + teamStats['username'];
    })
    .catch(error => {
        console.error("Failed to retrieve team:", error);
        alert("Something went wrong while loading this team.");
    });
}

let liberoHidden = true;

export function courtSwitch() {
    const lastButton = document.getElementById('playerSector0').children[0];
    const liberoButton = document.getElementById('playerSector6').children[0];

    if (liberoHidden) {
        liberoButton.hidden = false;
        lastButton.hidden = true;
        liberoHidden = false;
    } else {
        liberoButton.hidden = true;
        lastButton.hidden = false;
        liberoHidden = true;
    }
};

export function nameSwitch(event) {
    const liberoName = document.getElementById('liberoName');
    const lib1 = liberoName.children[0];
    const lib2 = liberoName.children[1];

    const lastName = document.getElementById('lastName');
    const last1 = lastName.children[0];
    const last2 = lastName.children[1];

    if (event.currentTarget.id === 'liberoName') {
        lib1.hidden = true;
        lib2.hidden = true;

        last1.hidden = false;
        last2.hidden = false;
    } else if (event.currentTarget.id === 'lastName') {
        last1.hidden = true;
        last2.hidden = true;

        lib1.hidden = false;
        lib2.hidden = false;
    } else {
        throw new Error("Something went WRONG!");
    }
};