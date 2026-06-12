document.querySelectorAll(".movie-option").forEach(option => {
    option.addEventListener("click", () => {
        
        document.querySelectorAll(".movie-option").forEach(o => o.classList.remove("selected"));
        
       
        option.classList.add("selected");

    
        document.getElementById("movieID").value = option.dataset.movieid;
    });
});
document.addEventListener('DOMContentLoaded', () => {
    const dateButtons = document.querySelectorAll('.date-button');
    const timeContainer = document.getElementById('timeContainer');
    const showDateInput = document.getElementById('showDate');
    const showTimeInput = document.getElementById('showTime');
    const nextButton = document.getElementById('btnNext');

    // Handle date selection
    dateButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            // Highlight date
            dateButtons.forEach(b => b.classList.remove('selected'));
            btn.classList.add('selected');

            // Save selected date
            showDateInput.value = btn.textContent.trim();

            // Clear previous times
            timeContainer.innerHTML = '';

            // Load times for this date
            const times = JSON.parse(btn.dataset.times);
            times.forEach(time => {
                const timeBtn = document.createElement('button');
                timeBtn.type = 'button';
                timeBtn.textContent = time;
                timeBtn.className = 'time-button';

                timeBtn.addEventListener('click', () => {
                    // Highlight selected time
                    document.querySelectorAll('.time-button').forEach(b => b.classList.remove('selected'));
                    timeBtn.classList.add('selected');

                  
                    showTimeInput.value = time;

                   
                    if (showDateInput.value && showTimeInput.value) {
                        nextButton.style.display = 'block';
                    }
                });

                timeContainer.appendChild(timeBtn);
            });

            
            nextButton.style.display = 'none';
        });
    });
});







