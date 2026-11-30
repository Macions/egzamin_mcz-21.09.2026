let kolejnoscZdj = 1;
let kolejnoscZdjTyl = 6;
let zdjecia = ["1.jpg", "2.jpg", "3.jpg", "4.jpg", "5.jpg", "6.jpg", "7.jpg"];
function poprzednie() {
	let zdjecie = document.getElementById("aktywneZdj");
	zdjecie.src = zdjecia[kolejnoscZdjTyl];
	kolejnoscZdjTyl--;
	if (kolejnoscZdjTyl < 0) {
		kolejnoscZdjTyl = 6;
	}
}
function nastepne() {
	let zdjecie = document.getElementById("aktywneZdj");
	zdjecie.src = zdjecia[kolejnoscZdj];
	kolejnoscZdj++;
	if (kolejnoscZdj == 6) {
		kolejnoscZdj = 0;
	}
}
