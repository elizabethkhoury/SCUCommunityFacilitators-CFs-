// Amita: checks the two forms on the My Account page before they are sent to PHP

function checkInfo(){
	const message = document.getElementById("saveMessage");
	message.innerHTML = "";

	let name = document.getElementById("fullName").value.trim();
	if(name == ""){
		message.innerHTML = "<span class='error'>Your name can't be blank.</span>";
		return false;
	}
	return true;
}

function checkPassword(){
	const message = document.getElementById("passwordMessage");
	message.innerHTML = "";

	let current = document.getElementById("currentPassword").value;
	let newPassword = document.getElementById("newPassword").value;
	try{
		if(current == "") throw "Please enter your current password.";
		if(newPassword.length < 8) throw "Your new password needs at least 8 characters.";
		if(newPassword == current) throw "Your new password has to be different.";
	}catch(err){
		message.innerHTML = "<span class='error'>" + err + "</span>";
		return false;
	}
	return true;
}
