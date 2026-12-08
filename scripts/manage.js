// Sarayu: checks the add/edit event form and asks "Are you sure?" before deleting

// Runs when the form is submitted. Returns false to stop it if something is missing.
function checkEvent(){
	const title = document.getElementById("title").value.trim();
	const date = document.getElementById("event_date").value;
	const time = document.getElementById("event_time").value.trim();
	const place = document.getElementById("location").value.trim();
	const flyer = document.getElementById("flyer");
	const message = document.getElementById("formError");

	message.innerHTML = "";

	if(title == ""){
		message.innerHTML = "Please enter a title.";
		return false;
	}
	if(date == ""){
		message.innerHTML = "Please pick a date.";
		return false;
	}
	if(time == ""){
		message.innerHTML = "Please enter a time.";
		return false;
	}
	if(place == ""){
		message.innerHTML = "Please enter a location.";
		return false;
	}
	if(flyer.files.length > 0){
		const file = flyer.files[0];
		if(file.type.indexOf("image/") != 0){
			message.innerHTML = "The flyer must be an image.";
			return false;
		}
		if(file.size > 2 * 1024 * 1024){
			message.innerHTML = "The flyer must be under 2 MB.";
			return false;
		}
	}
	return true;
}

// Runs when a Delete button is clicked. The form holds the event's title in data-title.
function confirmDelete(form){
	const title = form.getAttribute("data-title");
	return confirm("Are you sure you want to delete \"" + title + "\"?");
}