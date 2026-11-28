// damage report form

// hide the name and email box if anonymous is checked
function toggleAnonymous(){
	let anonymous = document.getElementById("anonymous").checked;
	if(anonymous){
		document.getElementById("contactBox").style.display = "none";
	}else{
		document.getElementById("contactBox").style.display = "block";
	}
}

// check the form before sending it
function checkReport(){
	const message = document.getElementById("reportMessage");
	message.innerHTML = "";

	let hall = document.getElementById("reportHall").value;
	let where = document.getElementById("where").value.trim();
	let what = document.getElementById("what").value.trim();
	try{
		if(hall == "") throw "Please pick the residence hall.";
		if(where == "") throw "Please say where it happened.";
		if(what == "") throw "Please say what happened.";
	}catch(err){
		message.innerHTML = err;
		return false;
	}
	return true;
}
