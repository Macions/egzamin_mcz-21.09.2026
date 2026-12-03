let cytatP = document.getElementById("cytatP");
let cytatD = document.getElementById("cytatD");
let cytatT = document.getElementById("cytatT");

cytatP.addEventListener("click", function () {
	cytatP.style.display = "none";
	cytatD.style.display = "block";
	cytatT.style.display = "none";
});

cytatD.addEventListener("click", function () {
	cytatD.style.display = "none";
	cytatT.style.display = "block";
});

cytatT.addEventListener("click", function () {
	cytatP.style.display = "block";
	cytatT.style.display = "none";
});
