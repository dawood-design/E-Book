document.querySelectorAll('.char-card').forEach(card => {
    card.addEventListener('click', () => {
        // Remove active class from all cards
        document.querySelectorAll('.char-card').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked card
        card.classList.add('active');
        
        // Add a simple sound effect or animation trigger here if needed
        console.log('Selected Character:', card.querySelector('span').innerText);
    });
});

document.querySelector('.play-btn').addEventListener('click', () => {
    alert('Game Starting... Get Ready for Battle!');
    // Here we could redirect to a game or start a loading animation
});
