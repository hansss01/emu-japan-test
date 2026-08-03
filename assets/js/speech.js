/**
 * ==========================================
 * EMU Japan Speech
 * Web Speech API
 * ==========================================
 */

function speakJapanese(text) {

    if (!('speechSynthesis' in window)) {

        alert("Browser tidak mendukung Speech API");

        return;

    }

    speechSynthesis.cancel();

    const speech = new SpeechSynthesisUtterance(text);

    speech.lang = "ja-JP";

    speech.rate = 0.9;

    speech.pitch = 1;

    speech.volume = 1;

    speechSynthesis.speak(speech);
    const voices = speechSynthesis.getVoices();

    const jp = voices.find(v => v.lang.startsWith("ja"));

    speech.voice = jp;
}