class Sequencer {
    constructor() {
        this.NOTES = ['C', 'C#', 'D', 'D#', 'E', 'F', 'F#', 'G', 'G#', 'A', 'A#', 'B'];
        this.OCTAVES = [3, 4];
        this.BARS = 2;
        this.STEPS_PER_BAR = 8;
        this.TOTAL_STEPS = this.BARS * this.STEPS_PER_BAR;
        
        this.audioContext = null;
        this.isPlaying = false;
        this.currentStep = 0;
        this.tempo = 120;
        this.timer = null;
        this.sequence = {};
        this.activeNotes = new Set();
              
        this.init();
    }
    
    init() {
        this.createKeyboard();
        this.createSequencer();
        this.setupEventListeners();
        this.loadInitialPattern();
    }
    
    createKeyboard() {
        const keyboard = document.getElementById('keyboard');
        keyboard.innerHTML = '';
        
        this.OCTAVES.forEach(octave => {
            this.NOTES.forEach(note => {
                const noteName = note + octave;
                const isBlackKey = note.includes('#');
                
                const key = document.createElement('div');
                key.className = `key ${isBlackKey ? 'black-key' : 'white-key'}`;
                key.dataset.note = noteName;
                key.textContent = noteName;
                
                key.addEventListener('mousedown', () => this.playNote(noteName));
                key.addEventListener('mouseup', () => this.stopNote(noteName));
                key.addEventListener('mouseleave', () => {
                    if (key.classList.contains('active')) {
                        this.stopNote(noteName);
                    }
                });
                
                keyboard.appendChild(key);
            });
        });
    }
    
    createSequencer() {
        const sequencer = document.getElementById('sequencer');
        sequencer.innerHTML = '';
        
        this.OCTAVES.forEach(octave => {
            this.NOTES.forEach(note => {
                const noteName = note + octave;
                this.sequence[noteName] = Array(this.TOTAL_STEPS).fill(false);
                
                const isBlackKey = note.includes('#');
                const noteRow = document.createElement('div');
                noteRow.className = `note-row ${isBlackKey ? 'black-key' : ''}`;
                
                const label = document.createElement('div');
                label.className = 'step-label';
                label.textContent = noteName;
                noteRow.appendChild(label);
                
                for (let i = 0; i < this.TOTAL_STEPS; i++) {
                    const step = document.createElement('div');
                    step.className = 'step';
                    step.dataset.note = noteName;
                    step.dataset.step = i;
                    step.addEventListener('click', (e) => this.toggleStep(e));
                    noteRow.appendChild(step);
                }
                
                sequencer.appendChild(noteRow);
            });
        });
        
        this.calculateStepWidth();
        window.addEventListener('resize', () => this.calculateStepWidth());
    }
    
    calculateStepWidth() {
        const sequencer = document.getElementById('sequencer');
        const availableWidth = sequencer.clientWidth - 60;
        const stepWidth = Math.max(20, Math.floor(availableWidth / this.TOTAL_STEPS));
        
        document.querySelectorAll('.step').forEach(step => {
            step.style.minWidth = `${stepWidth}px`;
        });
    }
    
    setupEventListeners() {
        document.getElementById('playButton').addEventListener('click', () => {
            this.isPlaying ? this.pausePlayback() : this.startPlayback();
        });
        
        document.getElementById('stopButton').addEventListener('click', () => this.stopPlayback());
        document.getElementById('clearButton').addEventListener('click', () => this.clearSequencer());
        document.getElementById('exportButton').addEventListener('click', () => this.exportPattern());
        document.getElementById('importButton').addEventListener('click', () => {
            document.getElementById('importFile').click();
        });
        document.getElementById('importFile').addEventListener('change', (e) => this.importPattern(e));
        
        document.getElementById('bpmSlider').addEventListener('input', (e) => {
            this.tempo = parseInt(e.target.value);
            document.getElementById('bpmValue').textContent = this.tempo;
            if (this.isPlaying) {
                this.pausePlayback();
                this.startPlayback();
            }
        });
    }
    
    playNote(note, velocity = 0.7) {
        if (!this.audioContext) {
            this.audioContext = new (window.AudioContext || window.webkitAudioContext)();
        }
        
        const frequency = this.getNoteFrequency(note);
        const oscillator = this.audioContext.createOscillator();
        const gainNode = this.audioContext.createGain();
        
        oscillator.type = 'sawtooth';
        oscillator.frequency.value = frequency;
        gainNode.gain.value = velocity;
        
        oscillator.connect(gainNode);
        gainNode.connect(this.audioContext.destination);
        
        oscillator.start();
        
        document.querySelectorAll(`.key[data-note="${note}"]`).forEach(key => {
            key.classList.add('active');
        });
        
        this.activeNotes.add({ note, oscillator, gainNode });
    }
    
    stopNote(note) {
        this.activeNotes.forEach(obj => {
            if (obj.note === note) {
                obj.gainNode.gain.exponentialRampToValueAtTime(0.001, this.audioContext.currentTime + 0.03);
                obj.oscillator.stop(this.audioContext.currentTime + 0.03);
                
                document.querySelectorAll(`.key[data-note="${note}"]`).forEach(key => {
                    key.classList.remove('active');
                });
            }
        });
        
        this.activeNotes = new Set([...this.activeNotes].filter(obj => obj.note !== note));
    }
    
    getNoteFrequency(note) {
        const noteName = note.slice(0, -1);
        const octave = parseInt(note.slice(-1));
        const noteIndex = this.NOTES.indexOf(noteName);
        return noteIndex === -1 ? 440 : 440 * Math.pow(2, (noteIndex - 9) / 12 + (octave - 4));
    }
    
    toggleStep(event) {
        const step = event.target;
        const note = step.dataset.note;
        const stepIndex = parseInt(step.dataset.step);
        
        this.sequence[note][stepIndex] = !this.sequence[note][stepIndex];
        step.classList.toggle('active', this.sequence[note][stepIndex]);
    }
    
    playSequence() {
        if (!this.isPlaying) return;
        
        document.querySelectorAll('.step.current').forEach(step => {
            step.classList.remove('current');
        });
        
        document.querySelectorAll(`.step[data-step="${this.currentStep}"]`).forEach(step => {
            step.classList.add('current');
        });
        
        Object.keys(this.sequence).forEach(note => {
            if (this.sequence[note][this.currentStep]) {
                this.playNote(note, 0.5);
                setTimeout(() => this.stopNote(note), 100);
            }
        });
        
        this.currentStep = (this.currentStep + 1) % this.TOTAL_STEPS;
        const stepDuration = 60 / this.tempo / 4;
        this.timer = setTimeout(() => this.playSequence(), stepDuration * 1000);
    }
    
    startPlayback() {
        if (this.isPlaying) return;
        this.isPlaying = true;
        this.currentStep = 0;
        document.getElementById('playButton');
        this.playSequence();
    }
    
    pausePlayback() {
        if (!this.isPlaying) return;
        this.isPlaying = false;
        clearTimeout(this.timer);
        document.getElementById('playButton');
        document.querySelectorAll('.step.current').forEach(step => {
            step.classList.remove('current');
        });
    }
    
    stopPlayback() {
        this.pausePlayback();
        this.currentStep = 0;
    }
    
    clearSequencer() {
        this.stopPlayback();
        Object.keys(this.sequence).forEach(note => {
            this.sequence[note] = Array(this.TOTAL_STEPS).fill(false);
        });
        document.querySelectorAll('.step').forEach(step => {
            step.classList.remove('active');
        });
    }

    loadInitialPattern() {
        const buff = document.getElementById('PatData');

            try {
            const data = JSON.parse(buff.textContent);
            console.log(data.pattern);
            
            if (!data.pattern || typeof data.pattern !== 'object') {
                throw new Error("Invalid pattern format");
            }
            
            if (data.bpm && !isNaN(data.bpm)) {
                const newBpm = Math.max(40, Math.min(200, parseInt(data.bpm)));
                this.tempo = newBpm;
                document.getElementById('bpmSlider').value = newBpm;
                document.getElementById('bpmValue').textContent = newBpm;
            }
            
            Object.keys(data.pattern).forEach(note => {
                if (this.sequence[note] && Array.isArray(data.pattern[note])) {
                    const stepsToCopy = Math.min(
                        this.sequence[note].length,
                        data.pattern[note].length
                    );
                    
                    for (let i = 0; i < stepsToCopy; i++) {
                        this.sequence[note][i] = Boolean(data.pattern[note][i]);
                    }
                }
            });
            
            this.updateSequencerView();
        } catch (error) {
            console.error("Initial pattern load error:", error);
        }
    }
    
    exportPattern() {
        const data = {
            name: "Sequencer Pattern",
            bpm: this.tempo,
            pattern: this.sequence,
        };
        
        const blob = new Blob([JSON.stringify(data, null, 2)], {type: "application/json"});
        const url = URL.createObjectURL(blob);
        
        const a = document.createElement('a');
        a.href = url;
        a.download = `sequencer-pattern.json`;
        document.body.appendChild(a);
        a.click();
        document.body.removeChild(a);
        URL.revokeObjectURL(url);
    }
    
    importPattern(event) {
        const file = event.target.files[0];
        if (!file) return;
        
        const reader = new FileReader();
        reader.onload = (e) => {
            try {
                const data = JSON.parse(e.target.result);
                
                if (!data.pattern || typeof data.pattern !== 'object') {
                    throw new Error("Invalid pattern format");
                }
                
                this.stopPlayback();
                this.clearSequencer();
                
                if (data.bpm && !isNaN(data.bpm)) {
                    const newBpm = Math.max(40, Math.min(200, parseInt(data.bpm)));
                    this.tempo = newBpm;
                    document.getElementById('bpmSlider').value = newBpm;
                    document.getElementById('bpmValue').textContent = newBpm;
                }
                
                Object.keys(data.pattern).forEach(note => {
                    if (this.sequence[note] && Array.isArray(data.pattern[note])) {
                        const stepsToCopy = Math.min(
                            this.sequence[note].length,
                            data.pattern[note].length
                        );
                        
                        for (let i = 0; i < stepsToCopy; i++) {
                            this.sequence[note][i] = Boolean(data.pattern[note][i]);
                        }
                    }
                });
                
                this.updateSequencerView();
                alert("Паттерн успешно загружен!");
            } catch (error) {
                console.error("Import error:", error);
                alert("Ошибка загрузки файла: " + error.message);
            } finally {
                event.target.value = '';
            }
        };
        reader.readAsText(file);
    }
    
    updateSequencerView() {
        Object.keys(this.sequence).forEach(note => {
            for (let i = 0; i < this.sequence[note].length; i++) {
                const step = document.querySelector(`.step[data-note="${note}"][data-step="${i}"]`);
                if (step) {
                    step.classList.toggle('active', this.sequence[note][i]);
                }
            }
        });
    }
}

document.addEventListener('DOMContentLoaded', () => new Sequencer());