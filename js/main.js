// ============= SCROLL ANIMATIONS =============
const observerOptions = {
  threshold: 0.1,
  rootMargin: '0px 0px -50px 0px'
};
const observer = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('animate-in');
      observer.unobserve(entry.target);
    }
  });
}, observerOptions);
document.addEventListener('DOMContentLoaded', () => {
  document.querySelectorAll('.scroll-animate').forEach(el => {
    el.style.opacity = '0';
    el.style.transform = 'translateY(30px)';
    observer.observe(el);
  });
  // Active nav link highlight
  const sections = document.querySelectorAll('section[id]');
  window.addEventListener('scroll', () => {
    const scrollY = window.scrollY + 100;
    sections.forEach(section => {
      const top = section.offsetTop;
      const height = section.offsetHeight;
      const id = section.getAttribute('id');
      const link = document.querySelector(`.nav-link[href*="${id}"]`);
      if (link) {
        if (scrollY >= top && scrollY < top + height) {
          link.classList.add('active');
        } else {
          link.classList.remove('active');
        }
      }
    });
  });
});
// ============= CONTACT FORM =============
function handleContactForm(e) {
  e.preventDefault();
  alert('Thank you! We will get back to you soon. 🙏');
  e.target.reset();
}
// ============= CHATBOT =============
const botResponses = {
  zodiac: "🔮 To recommend the perfect gemstone for your zodiac sign, I'd need to know your birth date. However, here's a quick guide:\n\n♈ Aries → Red Coral\n♉ Taurus → Diamond\n♊ Gemini → Emerald\n♋ Cancer → Pearl\n♌ Leo → Ruby\n♍ Virgo → Emerald\n♎ Libra → Diamond\n♏ Scorpio → Red Coral\n♐ Sagittarius → Yellow Sapphire\n♑ Capricorn → Blue Sapphire\n♒ Aquarius → Blue Sapphire\n♓ Pisces → Yellow Sapphire\n\nVisit us for a detailed consultation!",
  career: "💼 For career growth, these gems are most powerful:\n\n• Ruby (Manik) - Boosts leadership & authority\n• Yellow Sapphire (Pukhraj) - Attracts success & wisdom\n• Emerald (Panna) - Enhances communication & intellect\n\nThe right choice depends on your birth chart. Book a consultation for personalized advice!",
  cleanse: "✨ Here are the best ways to cleanse your gemstone:\n\n1. Moonlight Bath - Place under full moon for 4-6 hours\n2. Saltwater Soak - Submerge in sea salt water overnight\n3. Incense Smoke - Pass through sandalwood smoke\n4. Mantra Chanting - Recite the gem's planetary mantra 108 times\n\nCleanse regularly every 2-3 weeks for best results!",
  love: "❤️ For love and relationships, consider:\n\n• Diamond (Heera) - Strengthens Venus, attracts love\n• Rose Quartz - Opens heart chakra\n• Pearl (Moti) - Emotional balance & harmony\n• Opal - Enhances passion & creativity\n\nRemember, wearing the wrong stone can have adverse effects. Consult our astrologer first!",
  default: "🙏 Namaste! Thank you for your question. Our astrologers at CelestialGems can provide personalized guidance based on your birth chart.\n\nFor the most accurate recommendation, we consider:\n• Your zodiac sign & birth chart\n• Current planetary positions\n• Your specific life goals\n\nWould you like to ask about a specific concern? Try asking about zodiac gems, career stones, or gemstone care!"
};
function getResponse(message) {
  const lower = message.toLowerCase();
  if (lower.includes("zodiac") || lower.includes("sign") || lower.includes("rashi")) return botResponses.zodiac;
  if (lower.includes("career") || lower.includes("job") || lower.includes("work") || lower.includes("business")) return botResponses.career;
  if (lower.includes("clean") || lower.includes("cleanse") || lower.includes("purif")) return botResponses.cleanse;
  if (lower.includes("love") || lower.includes("marriage") || lower.includes("relation")) return botResponses.love;
  return botResponses.default;
}
function initChatbot() {
  const messagesContainer = document.getElementById('chatMessages');
  const chatInput = document.getElementById('chatInput');
  const chatForm = document.getElementById('chatForm');
  
  if (!chatForm) return;
  function addMessage(text, sender) {
    const div = document.createElement('div');
    div.className = `chat-message ${sender}`;
    
    const avatar = document.createElement('div');
    avatar.className = `chat-avatar ${sender === 'user' ? 'user-av' : 'bot'}`;
    avatar.innerHTML = sender === 'user' ? '<i class="bi bi-person-fill"></i>' : '<i class="bi bi-robot"></i>';
    
    const bubble = document.createElement('div');
    bubble.className = `chat-bubble ${sender === 'user' ? 'user-bubble' : 'bot-bubble'}`;
    bubble.textContent = text;
    
    div.appendChild(avatar);
    div.appendChild(bubble);
    messagesContainer.appendChild(div);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }
  function showTyping() {
    const div = document.createElement('div');
    div.className = 'chat-message';
    div.id = 'typingIndicator';
    div.innerHTML = `
      <div class="chat-avatar bot"><i class="bi bi-robot"></i></div>
      <div class="typing-dots"><span></span><span></span><span></span></div>
    `;
    messagesContainer.appendChild(div);
    messagesContainer.scrollTop = messagesContainer.scrollHeight;
  }
  function removeTyping() {
    const el = document.getElementById('typingIndicator');
    if (el) el.remove();
  }
  function sendMessage(text) {
    const message = text || chatInput.value.trim();
    if (!message) return;
    
    addMessage(message, 'user');
    chatInput.value = '';
    showTyping();
    
    setTimeout(() => {
      removeTyping();
      addMessage(getResponse(message), 'bot');
    }, 1200);
  }
  chatForm.addEventListener('submit', (e) => {
    e.preventDefault();
    sendMessage();
  });
  // Quick question buttons
  document.querySelectorAll('.quick-btn').forEach(btn => {
    btn.addEventListener('click', () => sendMessage(btn.textContent));
  });
}
document.addEventListener('DOMContentLoaded', initChatbot);