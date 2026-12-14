function pierwsze() {
	let inputRadioChecked = document.querySelector(
		'input[name="pierwsze"]:checked',
	);
	if (inputRadioChecked) {
		let selectedValue = inputRadioChecked.value;
		let pierwsze = document.getElementById("pierwsze");
		if (selectedValue === "blur") {
			let randomSize = Math.floor(Math.random() * 8) + 4;
			pierwsze.style.filter = `blur(${randomSize}px)`;
		} else if (selectedValue === "sepia") {
			pierwsze.style.filter = "sepia(100%)";
		} else {
			pierwsze.style.filter = "invert(100%)";
		}
	}
}
function drugie() {
	let drugie = document.getElementById("drugie");
	drugie.style.filter = "none";
}
function trzecie() {
	let drugie = document.getElementById("drugie");
	drugie.style.filter = "grayscale(100%)";
}

function czwarte() {
	let suwakWartosc = document.getElementById("suwak").value;
	let czwarte = document.getElementById("trzecie");
	czwarte.style.opacity = suwakWartosc / 100;
}

function piate() {
	let suwakWartosc = document.getElementById("suwakD").value;
	let czwarte = document.getElementById("czwarte");
	czwarte.style.filter = `brightness(${suwakWartosc}%)`;
}
