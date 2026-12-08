// Amita: shows "Upcoming" events on a hall's home page.
// It asks events_json.php for the events. fetch() gives back a Promise,
// so .then() runs when the answer comes back and .catch() runs if something goes wrong.

// Makes text safe to put inside HTML, so an event title can't run as code
function safe(text){
	const box = document.createElement("div");
	box.textContent = text;
	return box.innerHTML;
}

// One event (a class, like the Car class from class)
class HallEvent{
	constructor(title, date, time, hosts, link){
		this.title = title;
		this.date = date;
		this.time = time;
		this.hosts = hosts;
		this.link = link;
	}

	// Makes the HTML for this event
	toHTML(){
		// the whole event is a link to its card on the events page
		let html = "<a class='eventLink' href='" + this.link + "'><p><span class='date'>" + safe(this.date) + "</span> &nbsp; <b>" + safe(this.title) + "</b><br/>";
		// only show the parts the flyer has
		let parts = [];
		if(this.time != ""){
			parts.push(safe(this.time));
		}
		if(this.hosts != ""){
			parts.push("Hosted by " + safe(this.hosts));
		}
		html += "<span class='small'>" + parts.join(" &middot; ") + "</span></p></a>";
		return html;
	}
}

function loadRecent(hall){
	const list = document.getElementById("recentList");

	fetch("events_json.php?hall=" + hall + "&upcoming=1")
		.then(function(response){
			if(!response.ok){
				throw "The events page didn't answer.";
			}
			return response.text();
		})
		.then(function(text){
			const data = JSON.parse(text); // turns the JSON text into a JavaScript object

			if(data.events.length == 0){
				list.innerHTML = "<p class='small'>No upcoming events right now. Check back soon!</p>";
				return;
			}

			let html = "";
			for(let i = 0; i < data.events.length; i++){
				const e = data.events[i];
				const link = "events.php?hall=" + hall + "#event-" + e.id;
				const ev = new HallEvent(e.title, e.date, e.time, e.hosts, link);
				html += ev.toHTML();
				if(i < data.events.length - 1){
					html += "<hr/>";
				}
			}
			list.innerHTML = html;
		})
		.catch(function(err){
			list.innerHTML = "<p class='small'>Events couldn't load right now. Try refreshing the page.</p>";
		});
}
