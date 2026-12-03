function loadJobs() {
    var loc = document.getElementById("location").value;
    var sk = document.getElementById("skill").value;
    var text = "";

    for (var i = 0; i < jobs.length; i++) {
        var matchLoc = (loc == "" || jobs[i].location == loc);
        var matchSkill = (sk == "" || jobs[i].skill.indexOf(sk) != -1);

        if (matchLoc && matchSkill) {
            text += '<div class="job-card">';
            text += '<h3>' + jobs[i].title + '</h3>';
            text += '<p>' + jobs[i].company + ' - ' + jobs[i].location + '</p>';
            text += '<p>Skill: ' + jobs[i].skill + '</p>';
            text += '<a class="view-btn" href="job.php?id=' + jobs[i].id + '">View Job</a>';
            text += '</div>';
        }
    }

    if (text == "") {
        text = "<p>No jobs found.</p>";
    }

    document.getElementById("jobs").innerHTML = text;
}

loadJobs();