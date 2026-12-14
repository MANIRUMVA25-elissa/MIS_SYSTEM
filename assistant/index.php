
<?php
// Protect the assistant using the existing MIS login system.
require_once __DIR__ . '/../includes/auth_check.php';
?>
<!DOCTYPE html>
<html lang="rw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>MIS Assistant</title>

<style>
:root {
    --blue: #2457d6;
    --dark: #172b4d;
    --bg: #f4f7fc;
    --white: #ffffff;
    --muted: #69778c;
    --border: #e4eaf3;
}

* {
    box-sizing: border-box;
}

body {
    margin: 0;
    padding: 25px;
    background: var(--bg);
    color: var(--dark);
    font-family: Arial, sans-serif;
}

.container {
    max-width: 1100px;
    margin: auto;
}

.header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
    margin-bottom: 25px;
}

.header h1 {
    margin: 0 0 7px;
    font-size: 26px;
}

.header p {
    color: var(--muted);
    margin: 0;
}

.status {
    background: #e7f8ef;
    color: #16834b;
    border-radius: 20px;
    padding: 9px 15px;
    font-size: 13px;
}

.grid {
    display: grid;
    grid-template-columns: 1.6fr 1fr;
    gap: 20px;
}

.card {
    background: var(--white);
    border: 1px solid var(--border);
    border-radius: 16px;
    padding: 22px;
    box-shadow: 0 5px 20px rgba(20, 40, 80, .04);
}

.assistant-top {
    text-align: center;
    padding: 20px 10px;
}

.avatar {
    width: 95px;
    height: 95px;
    border-radius: 50%;
    margin: auto;
    display: grid;
    place-items: center;
    font-size: 42px;
    background: #eaf0ff;
    color: var(--blue);
}

.assistant-top h2 {
    margin-bottom: 6px;
}

.muted {
    color: var(--muted);
    font-size: 14px;
}

.controls {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 10px;
    margin: 18px 0;
}

button {
    cursor: pointer;
    border: none;
    border-radius: 9px;
    padding: 12px 17px;
    font-weight: 600;
    font-size: 14px;
}

.primary {
    background: var(--blue);
    color: white;
}

.secondary {
    background: #eaf0ff;
    color: var(--blue);
}

.danger {
    background: #fff0f0;
    color: #c33;
}

button:disabled {
    opacity: .5;
    cursor: not-allowed;
}

.chat {
    height: 300px;
    overflow-y: auto;
    border: 1px solid var(--border);
    border-radius: 12px;
    padding: 13px;
    background: #fbfcff;
}

.message {
    max-width: 85%;
    padding: 12px 14px;
    border-radius: 12px;
    margin-bottom: 12px;
    line-height: 1.5;
    overflow-wrap: anywhere;
}

.assistant-message {
    background: #eaf0ff;
    color: #193b86;
}

.user-message {
    background: #e8f7ee;
    color: #17653a;
    margin-left: auto;
}

.chat-form {
    display: flex;
    gap: 9px;
    margin-top: 13px;
}

input, select {
    width: 100%;
    min-width: 0;
    border: 1px solid var(--border);
    border-radius: 9px;
    padding: 12px;
    font-size: 14px;
    outline: none;
}

input:focus, select:focus {
    border-color: var(--blue);
}

.chat-form button {
    white-space: nowrap;
}

.section-title {
    margin-top: 0;
    font-size: 18px;
}

.notice {
    padding: 14px;
    border-radius: 10px;
    background: #f4f7ff;
    border-left: 4px solid var(--blue);
    margin-bottom: 12px;
}

.notice strong {
    display: block;
    margin-bottom: 5px;
}

.setting {
    margin: 17px 0;
}

.setting label {
    display: block;
    font-size: 14px;
    font-weight: 600;
    margin-bottom: 8px;
}

.small-note {
    font-size: 12px;
    color: var(--muted);
    line-height: 1.6;
}

#statusText {
    text-align: center;
    color: var(--muted);
    font-size: 13px;
    min-height: 20px;
}

@media(max-width: 750px) {
    body {
        padding: 13px;
    }

    .grid {
        grid-template-columns: 1fr;
    }

    .chat-form {
        flex-wrap: wrap;
    }
}
</style>
</head>

<body>
<div class="container">

    <div class="header">
        <div>
            <h1>MIS Assistant</h1>
            <p>Umufasha wawe muri MIS SYSTEM PRO</p>
        </div>
        <span class="status">● Voice test mode</span>
    </div>

    <div class="grid">

        <section class="card">
            <div class="assistant-top">
                <div class="avatar">🎙️</div>
                <h2>Mwaramutse!</h2>
                <p class="muted">
                    Ndi MIS Assistant. Mushobora kuganira ukoresheje ijwi
                    cyangwa kwandika ubutumwa.
                </p>
            </div>

            <div class="controls">
                <button class="primary" id="micButton" type="button">
                    🎤 Vuga
                </button>

                <button class="secondary" id="stopButton" type="button">
                    ■ Hagarika
                </button>

                <button class="secondary" id="testButton" type="button">
                    🔊 Gerageza ijwi
                </button>
            </div>

            <p id="statusText">Witeguye kugerageza.</p>

            <div class="chat" id="chatBox" aria-live="polite">
                <div class="message assistant-message">
                    Mwaramutse! Ndi hano kugira ngo ngufashe.
                    Tangira umbaze ikibazo.
                </div>
            </div>

            <form class="chat-form" id="chatForm">
                <input
                    type="text"
                    id="messageInput"
                    placeholder="Andika ubutumwa hano..."
                    autocomplete="off"
                    required
                >
                <button class="primary" type="submit">Ohereza</button>
            </form>
        </section>

        <aside>
            <section class="card">
                <h3 class="section-title">Igenamiterere ry'ijwi</h3>

                <div class="setting">
                    <label for="voiceSelect">Ijwi rikoreshwa</label>
                    <select id="voiceSelect">
                        <option value="">Ijwi rya browser</option>
                    </select>
                </div>

                <div class="setting">
                    <label for="rate">Umuvuduko wo kuvuga</label>
                    <input
                        type="range"
                        id="rate"
                        min="0.7"
                        max="1.3"
                        step="0.1"
                        value="1"
                    >
                </div>

                <div class="setting">
                    <label>
                        <input type="checkbox" id="soundEnabled" checked>
                        Emeza ko ijwi rikora
                    </label>
                </div>

                <p class="small-note">
                    Ijwi ry'umugabo n'Ikinyarwanda bizaterwa n'amajwi
                    yashyizwe muri browser yawe. Tuzongeramo voice service
                    yabugenewe mu cyiciro gikurikira.
                </p>
            </section>

            <section class="card" style="margin-top:20px">
                <h3 class="section-title">Ibikorwa bizakurikiraho</h3>

                <div class="notice">
                    <strong>📅 Attendance Reminder</strong>
                    Umufasha azajya yibutsa abarimu gufata attendance.
                </div>

                <div class="notice">
                    <strong>📢 Announcements</strong>
                    Azajya asoma amatangazo y'ishuri.
                </div>

                <div class="notice">
                    <strong>🔔 Notifications</strong>
                    Azajya ageza ubutumwa ku babugenewe.
                </div>

                <p class="small-note">
                    Ibi ni ibice biteganyijwe. Ntabwo birahuzwa na database
                    cyangwa API muri iyi ntambwe.
                </p>
            </section>
        </aside>

    </div>
</div>

<script>
const chatBox = document.getElementById('chatBox');
const messageInput = document.getElementById('messageInput');
const chatForm = document.getElementById('chatForm');
const micButton = document.getElementById('micButton');
const stopButton = document.getElementById('stopButton');
const testButton = document.getElementById('testButton');
const statusText = document.getElementById('statusText');
const voiceSelect = document.getElementById('voiceSelect');
const soundEnabled = document.getElementById('soundEnabled');

let availableVoices = [];
let recognition = null;

function loadVoices() {
    if (!('speechSynthesis' in window)) return;

    availableVoices = window.speechSynthesis.getVoices();

    voiceSelect.innerHTML = '<option value="">Ijwi rya browser</option>';

    availableVoices.forEach((voice, index) => {
        const option = document.createElement('option');
        option.value = index;
        option.textContent = `${voice.name} (${voice.lang})`;
        voiceSelect.appendChild(option);
    });
}

if ('speechSynthesis' in window) {
    loadVoices();
    window.speechSynthesis.onvoiceschanged = loadVoices;
}

function addMessage(text, sender) {
    const message = document.createElement('div');
    message.className = sender === 'user'
        ? 'message user-message'
        : 'message assistant-message';

    message.textContent = text;
    chatBox.appendChild(message);
    chatBox.scrollTop = chatBox.scrollHeight;
}

function speak(text) {
    if (!soundEnabled.checked) return;

    if (!('speechSynthesis' in window)) {
        statusText.textContent = 'Browser yawe ntishyigikira gusoma ubutumwa.';
        return;
    }

    window.speechSynthesis.cancel();

    const utterance = new SpeechSynthesisUtterance(text);
    utterance.lang = 'rw-RW';
    utterance.rate = Number(document.getElementById('rate').value);

    const selectedVoice = voiceSelect.value;

    if (selectedVoice !== '') {
        utterance.voice = availableVoices[Number(selectedVoice)];
        utterance.lang = utterance.voice.lang;
    } else {
        const kinyarwandaVoice = availableVoices.find(
            voice => voice.lang.toLowerCase().startsWith('rw')
        );

        if (kinyarwandaVoice) {
            utterance.voice = kinyarwandaVoice;
            utterance.lang = kinyarwandaVoice.lang;
        }
    }

    utterance.onstart = () => {
        statusText.textContent = 'MIS Assistant iri kuvuga...';
    };

    utterance.onend = () => {
        statusText.textContent = 'Ijwi rirangiye.';
    };

    utterance.onerror = () => {
        statusText.textContent = 'Ijwi ntiryakunze gukora.';
    };

    window.speechSynthesis.speak(utterance);
}

// This is only a temporary test response.
// The real API connection will replace this function.
function getTestReply(message) {
    const text = message.toLowerCase();

    if (text.includes('attendance')) {
        return 'Attendance izahuzwa na MIS database mu ntambwe ikurikira.';
    }

    if (text.includes('student') || text.includes('umunyeshuri')) {
        return 'Nzajya ngufasha ku makuru y abanyeshuri igihe tuzaba twahujije database.';
    }

    if (text.includes('amakuru') || text.includes('hello')) {
        return 'Ni meza murakoze! Nakugirira iki uyu munsi?';
    }

    return 'Murakoze ku butumwa bwawe. Ubu ndi mu buryo bwo kugerageza ijwi. Tuzahuza ubwonko bw umufasha na API mu ntambwe ikurikira.';
}

function sendMessage(text) {
    const cleanText = text.trim();
    if (!cleanText) return;

    addMessage(cleanText, 'user');

    const reply = getTestReply(cleanText);
    addMessage(reply, 'assistant');
    speak(reply);
}

chatForm.addEventListener('submit', function(event) {
    event.preventDefault();
    sendMessage(messageInput.value);
    messageInput.value = '';
});

testButton.addEventListener('click', function() {
    speak('Mwaramutse. Ndi MIS Assistant. Nishimiye kubafasha.');
});

stopButton.addEventListener('click', function() {
    if ('speechSynthesis' in window) {
        window.speechSynthesis.cancel();
    }

    if (recognition) {
        recognition.stop();
    }

    statusText.textContent = 'Ijwi ryahagaritswe.';
});

const SpeechRecognition =
    window.SpeechRecognition || window.webkitSpeechRecognition;

if (SpeechRecognition) {
    recognition = new SpeechRecognition();

    recognition.lang = 'rw-RW';
    recognition.continuous = false;
    recognition.interimResults = false;

    recognition.onstart = function() {
        statusText.textContent = 'Ndumva ibyo muvuga...';
        micButton.disabled = true;
    };

    recognition.onresult = function(event) {
        const transcript = event.results[0][0].transcript;
        messageInput.value = transcript;
        sendMessage(transcript);
        messageInput.value = '';
    };

    recognition.onerror = function(event) {
        statusText.textContent =
            'Microphone: ' + event.error +
            '. Gerageza kwandika ubutumwa.';
    };

    recognition.onend = function() {
        micButton.disabled = false;
    };
} else {
    micButton.disabled = true;
    statusText.textContent =
        'Browser yawe ntishyigikira kumva ijwi. Ushobora kwandika ubutumwa.';
}

micButton.addEventListener('click', function() {
    if (recognition) {
        recognition.start();
    }
});
</script>

</body>
</html>
