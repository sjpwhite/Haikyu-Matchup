function randomInt(min, max) {
  const minCeiled = Math.ceil(min);
  const maxFloored = Math.floor(max);
  return Math.floor(Math.random() * (maxFloored - minCeiled + 1) + minCeiled); // The maximum is inclusive and the minimum is inclusive
}

const maleNames = [
    "Stephen", "Lucas", "Mischa", "Danilio", "Mick", "James", "Edgar",
    "Jack", "Jeff", "Joseph", "Jonathan", "Andrew", "Henry", "David",
    "Kevin", "Kanye", "Wayne", "Tyrese", "Terry", "Jermaine", "Alejandro",
    "Alexander", "Juan", "Jesus", "Dwayne", "Peter", "Chris", "Christopher",
    "Lee", "Robert", "Patrick", "Maciej", "Lewis", "David", "Tommy", "Arthur",
    "John"
];

const femaleNames = [
    "Mary", "Carola", "Marie", "Katie", "Delilah", "Anne", "Christina",
    "Rebecca", "Lucy", "Kiwi", "Catherine", "Nora", "Brittney", "Lila",
    "Kate", "Jane", "Priscilla", "Sophia", "Sofia", "Miranda", "Veronica",
    "Vera", "Hannah", "Flora", "Denise", "Summer", "Iris", "Ursula", "Yasmin",
    "Tyna", "Remy", "Wanda", "Quincy", "Ada", "Polly", "Jolene", "Mari"
];

const otherNames = maleNames.concat(femaleNames);

const lastNames = [
    "Nyugen", "West", "White", "Smith", "Stephenson", "Hamilton", "Meyer", "Meijer",
    "Winston", "Lee", "Santiago", "Martinez", "Buckley", "Fisher", "Mays", "Cook", "Parrish",
    "Shelby", "Kimber", "Changretta", "Blake", "Thorne", "Noble", "York", "Lyons", "Logan",
    "Blackburn", "Wilkinson", "Palmer", "Yamal", "Gay", "Mcintosh", "Sosa", "Archer", "Orr",
    "Cross", "Fitzgerald", "Walter", "Wyatt"
];

const nations = [
    "American", "Belgian", "Brazilian", "British", "Canadian", "Danish", "Dutch", 
    "Finnish", "French", "German", "Iranian", "Irish", "Italian", "Japanese", 
    "Luxembourgish", "Mexican", "Norwegian", "Portuguese", "Polish", "Spanish", "Swedish", "Swiss"
];

const positions = ['Setter', 'Middle Blocker', "Outside Hitter", "Opposite Hitter", "Libero"];

const stats = [
    "power", "speed", "receive", "block", "jump",
    "serve", "setting", "technique", "game_sense", "stamina"
];

function randomStats() {
    document.getElementById("hiddenImage").hidden = false;
    const charGender = randomInt(0, 2);
    if (charGender === 0) {
        document.getElementById('maleGender').checked = true;
        document.getElementById('charName').value = maleNames[randomInt(0, (maleNames.length - 1))];
    } else if (charGender === 1) {
        document.getElementById('femaleGender').checked = true;
        document.getElementById('charName').value = femaleNames[randomInt(0, (femaleNames.length - 1))];
    } else {
        document.getElementById('otherGender').checked = true;
        document.getElementById('charName').value = otherNames[randomInt(0, (otherNames.length - 1))];
    }

    document.getElementById('charName').value += ' ' + lastNames[randomInt(0, (lastNames.length - 1))];

    document.getElementById('charNation').value = nations[randomInt(0, (nations.length - 1))];
    
    document.getElementById('charAge').value = randomInt(16, 99);
    document.getElementById('charHeight').value = randomInt(100, 240);

    document.getElementById('charPosition').value = positions[randomInt(0, 4)];
    stats.forEach(stat => {
        document.getElementById(stat).value = randomInt(1, 99);
    });
}

randomize.addEventListener('click', randomStats);