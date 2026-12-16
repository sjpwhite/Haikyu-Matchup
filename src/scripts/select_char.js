const charInfo = document.getElementById('chardContent');
const charInfos = charInfo.children

const chardBanner = charInfos['chardBanner'];
const charName = chardBanner.children[0];

const charFlag = charInfos['chardNation'];

const charTop = charInfos[2].children[0].children;

const charAge = charTop[0];
const charRating = charTop[1];
const charImage = charTop[2];
const charHeight = charTop[3];
const charPosition = charTop[4];

const charTeam = charInfos['chardTeam'].children[0];

const chardStats = charInfos['chardBottom'];

const charStats = [
    "power", "speed", "receive", "block",
    "jump", "serve", "setting",
    "technique", "game_sense"
];



const charAuthor = charInfos['chardAuthor'];

export async function selectChar(event) {
    const charID = event.currentTarget.id
    fetch(`http://127.0.0.1:8000/includes/getCHARdata.php?char_id=${charID}`)
    .then(response => response.json())
    .then(data => {
        console.log(data);
        
        charName.innerHTML = data['name'];
        charFlag.src = '../src/images/nations/' + data['nationality'].toLowerCase().replace(/\s/g, "") + '.png';
        chardBanner.style.backgroundColor = data['color'];

        charAge.innerHTML = data['age'] + ' yrs';
        charHeight.innerHTML = data['height'] + 'cm';

        charImage.src = "../src/images/char_images/"
        charImage.src += (data['user_id'] === 2) ? 
            "preset/" :
            "custom/";
        charImage.src += data['image'];
        charImage.style.borderColor = data['color'];

        charPosition.innerHTML = data['position'];

        charTeam.innerHTML = data['team_name'];

        const charAverage = (data['position'] === 'Libero') ?
            (data['speed'] + data['receive'] + data['setting'] +
            data['technique'] + data['game_sense'] + data['stamina']) / 6
            :
            (data['power'] + data['speed'] + data['receive'] + data['block'] +
            data['jump'] + data['serve'] + data['setting'] + data['technique'] +
            data['game_sense']+data['stamina']) / 10;

        charRating.innerHTML = Number(charAverage.toFixed(1));


        charStats.forEach(stat => {
            const thing = document.getElementById(stat);
            if (data[stat] === 1) {
                thing.innerHTML = thing.innerHTML.replace(/\d{1,2}|N\/A/, "N/A");
            } else {
            thing.innerHTML = thing.innerHTML.replace(/\d{1,2}|N\/A/, data[stat]);
            };
        });

        charAuthor.innerHTML = data['username'];

    })
}