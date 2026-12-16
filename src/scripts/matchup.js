let selectedTeams = {
    1: null,
    2: null
};

function teamDisplay(event) {
    const submitButton = document.getElementById("matchSubmit");
    if(event.currentTarget.className === 'exitButton') {
        event.currentTarget.parentElement.style.display = 'none'; // teamPlayers
        event.currentTarget.parentElement.parentElement.children[2].style.display = 'grid'; // teamPicker
        event.currentTarget.parentElement.parentElement.children[0].hidden = true; // teamName
        event.currentTarget.parentElement.parentElement.children[1].style.display = 'none'; // teamLibero
        
        submitButton.style.display = 'none';

        event.currentTarget.parentElement.children[1].value = '';
        selectedTeams[event.currentTarget.parentElement.id[4]] = null;
        return "Done";
    }
    
    const team = event.currentTarget.id[4];
    const teamID = event.currentTarget.id.substring(7);

    

    if(teamID === selectedTeams[1] ||
       teamID === selectedTeams[2]) {
        console.log("You can't play the same team twice!");
        return;
    }

    if(typeof selectedTeams[team] !== 'undefined') {
        selectedTeams[team] = teamID;
    }


    const teamCourt = event.currentTarget.parentElement.parentElement;

    const teamName = teamCourt.children[0];
    const teamLib = teamCourt.children[1];
    const teamPicker = teamCourt.children[2];
    const teamPlayers = teamCourt.children[3];

    const teamInput = teamPlayers.children[1];
    

    teamPicker.style.display = 'none';
    teamPlayers.style.display = 'grid';
    teamLib.style.display = 'grid';
    teamName.hidden = false;

    let courtIndex = 0;

    fetch(`/includes/getTEAMdata.php?team_id=${teamID}`)
    .then(response => response.json())
    .then(data => {
        if (!Array.isArray(data) || data.length !== 7) {
            throw new Error("Invalid team roster.");
        }
        const teamStats = data[0];

        teamName.textContent = teamStats['team_name'];
        teamName.style.color = teamStats['color'];
        teamInput.value = teamStats['team_id'];

        for(let i = 0; i < 7; i++) {
            if(data[i]['position'] === 'Libero') {
                teamLib.children[0].src = '../src/images/char_images/';
                teamLib.children[0].src += (data[i]['char_user_id'] === 2) ?
                    'preset/' :
                    'custom/';
                teamLib.children[0].src += data[i]['image'];
                continue;
            }
            document.getElementById(`t${team}p${courtIndex}`).children[0].src = '../src/images/char_images/';
            document.getElementById(`t${team}p${courtIndex}`).children[0].src += (data[i]['char_user_id'] === 2) ?
                'preset/' :
                'custom/';
            document.getElementById(`t${team}p${courtIndex}`).children[0].src += data[i]['image'];
            courtIndex++;
        }

        if  (
            document.getElementById("team1").value !== '' &&
            document.getElementById("team2").value !== ''
            ) {
                submitButton.style.display = 'block';
            }
    })
    .catch(error => {
        console.error("Failed to retrieve team:", error);
        alert("Something went wrong while loading this team.");
    });
}

function simulateMatch(event) {
    const team1 = document.getElementById("team1").value;
    const team2 = document.getElementById("team2").value;

    const div1 = document.getElementById("matchWinner");
    const div2 = document.getElementById("matchSets");
    const div3 = document.getElementById("matchStats");

    const setResults = document.getElementById("matchSets");
    const remainingSets = setResults.childElementCount;

    const winnerBanner = document.getElementById("matchWinner");
    const winnerName = document.getElementById("winnerName");
    const nameMVP = document.getElementById("mvpName");

    const statWinners = document.getElementById("statWinners");
    const statAmounts = document.getElementById("statAmounts");

    event.preventDefault();

    for(let i = 0; i < remainingSets; i++) {
        setResults.firstElementChild.remove();
    }

    fetch(`/matches/simulator/simulate.php`, {
        method: "POST",
        headers: {
            'Content-type': 'application/json'
        },
        body: JSON.stringify({
            team1id: team1,
            team2id: team2
        })
    })
    .then(response => response.json())
    .then(data => {
        console.log(data);
        winnerName.textContent = data['teams'][data['winner']]['team_name'] + ' WINS!';

        nameMVP.textContent = 'MVP: ' + data['mvpName'];

        for(let i = 0; i < data['setScores']['length']; i++) {
            let setResult = document.createElement("p");
            setResult.textContent = (data['setScores'][i][1] > data['setScores'][i][2]) ?
                data['teams'][1]['team_name'] + ": " + data['setScores'][i][1] + " | " + data['teams'][2]['team_name'] + ": " + data['setScores'][i][2] :
                data['teams'][2]['team_name'] + ": " + data['setScores'][i][2] + " | " + data['teams'][1]['team_name'] + ": " + data['setScores'][i][1];

            setResults.appendChild(setResult);
        }

        for(let i = 0; i < 5; i++) {
            statAmounts.children[i].textContent = data['bestPlayers']['bestAmounts'][i];
            statWinners.children[i].textContent = data['bestPlayers']['bestWinners'][i];
        }

        matchWinner.style.backgroundColor = data['teams'][data['winner']]['team_color'];
        matchSets.style.backgroundColor = data['teams'][data['winner']]['team_color'];
        matchStats.style.backgroundColor = data['teams'][data['winner']]['team_color'];

    })
}



document.querySelectorAll('.teamDiv').forEach(button => {
    button.addEventListener('click', (event) => teamDisplay(event));
});

document.querySelectorAll('.exitButton').forEach(button => {
    button.addEventListener('click', (event) => teamDisplay(event));
});

document.getElementById("matchUp").addEventListener('submit', (event) => simulateMatch(event));