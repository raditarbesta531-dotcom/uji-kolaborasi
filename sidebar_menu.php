<div class="sidebar">
    <h2>Menu Admin</h2>
    <ul>
        <li><a href="index.php">💻 Dashboard</a></li>
        <li><a href="data_warga.php">👥 Kelola Warga</a></li>
        <li><a href="bansos.php">🎁 Kelola Bansos</a></li>
        <li><a href="logout.php">🚪 Logout</a></li>
    </ul>
</div>

<script>
function playSound() {
    const audioContext = new (window.AudioContext || window.webkitAudioContext)();
    const oscillator = audioContext.createOscillator();
    const gainNode = audioContext.createGain();

    oscillator.connect(gainNode);
    gainNode.connect(audioContext.destination);

    oscillator.frequency.setValueAtTime(800, audioContext.currentTime);
    oscillator.type = 'sine';

    gainNode.gain.setValueAtTime(0.3, audioContext.currentTime);
    gainNode.gain.exponentialRampToValueAtTime(0.01, audioContext.currentTime + 0.2);

    oscillator.start(audioContext.currentTime);
    oscillator.stop(audioContext.currentTime + 0.2);
}

document.addEventListener('DOMContentLoaded', function() {
    const buttons = document.querySelectorAll('input[type="submit"], button, a');
    buttons.forEach(button => {
        button.addEventListener('click', playSound);
    });
});
</script>
