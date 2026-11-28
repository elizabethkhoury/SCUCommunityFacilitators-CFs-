// show only the floor picked in the dropdown

function showFloor(){
	let picked = document.getElementById("floorSelect").value;
	let sections = document.getElementsByClassName("floorSection");

	for(let i = 0; i < sections.length; i++){
		if(picked == "all" || sections[i].id == "floor-" + picked){
			sections[i].style.display = "block";
		}else{
			sections[i].style.display = "none";
		}
	}
}
