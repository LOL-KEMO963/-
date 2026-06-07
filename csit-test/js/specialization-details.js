// Specialization Details JavaScript
class SpecializationDetails {
    constructor() {
        this.specializationData = null;
        this.userName = 'Student'; // Default name
        this.init();
    }

    init() {
        console.log('Specialization Details Initialized');
        this.loadUserData();
        this.loadSpecializationData();
        this.setupEventListeners();
    }

    loadUserData() {
        // In real app, this would come from user session or database
        // For now, we'll use a default name or get from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        this.userName = urlParams.get('username') || 'Student';
    }

    loadSpecializationData() {
        // Get specialization from URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        const specialization = urlParams.get('spec');
        let percentage = parseInt(urlParams.get('percentage'), 10);

        if (isNaN(percentage)) {
            percentage = 0;
        }


        if (specialization) {
            this.specializationData = this.getSpecializationData(specialization, percentage);

            if (!this.specializationData) {
                this.showError('Invalid specialization');
                return;
            }

            this.updateUI();
        }

    }

    getSpecializationData(specialization, percentage) {
        const data = {
            'information-systems': {
                title: 'Information Systems',
                icon: '📊',
                color: 'var(--information-systems)',
                percentage: percentage,
                description: `Based on your comprehensive assessment results, ${this.userName} has demonstrated exceptional aptitude in Information Systems with a ${percentage}% compatibility score. This specialization focuses on integrating technology with business processes to solve complex organizational challenges. ${this.userName}'s analytical thinking and problem-solving skills make you an ideal candidate for roles that bridge technical and business domains.`,
                match: `${percentage}%`,
                level: this.calculateLevel(percentage),
                growth: this.calculateGrowth(percentage),
                recommendation: `${this.userName} shows strong potential in business process analysis and system design. Your results indicate excellent capabilities in understanding organizational needs and translating them into technical solutions.`,
                courses: [
                    {
                        icon: '🎓',
                        title: 'Management Information Systems',
                        desc: 'Comprehensive course covering business systems analysis and design',
                        link: '#'
                    },
                    {
                        icon: '💼',
                        title: 'Business Intelligence & Analytics',
                        desc: 'Learn data-driven decision making and business analytics',
                        link: '#'
                    },
                    {
                        icon: '🔄',
                        title: 'ERP Systems Fundamentals',
                        desc: 'Understanding enterprise resource planning systems',
                        link: '#'
                    },
                    {
                        icon: '📈',
                        title: 'Database Management Systems',
                        desc: 'Master SQL and database design principles',
                        link: '#'
                    }
                ],
                websites: [
                    {
                        icon: '🌐',
                        title: 'ISACA Resources',
                        desc: 'Professional association for IT governance',
                        link: 'https://www.isaca.org'
                    },
                    {
                        icon: '📚',
                        title: 'AIS World',
                        desc: 'Academic resources for information systems',
                        link: 'https://aisworld.org'
                    },
                    {
                        icon: '💡',
                        title: 'CIO Magazine',
                        desc: 'Latest trends in business technology',
                        link: 'https://www.cio.com'
                    }
                ],
                books: [
                    {
                        icon: '📖',
                        title: 'Management Information Systems',
                        desc: 'Comprehensive textbook by Laudon & Laudon',
                        link: '#'
                    },
                    {
                        icon: '📘',
                        title: 'Business Intelligence Guidebook',
                        desc: 'Complete guide to BI implementation',
                        link: '#'
                    }
                ],
                tools: [
                    {
                        icon: '🛠️',
                        title: 'SQL & Database Management',
                        desc: 'Essential for data management and queries',
                        link: '#'
                    },
                    {
                        icon: '📊',
                        title: 'Tableau/Power BI',
                        desc: 'Data visualization and business intelligence',
                        link: '#'
                    }
                ],
                careers: [
                    {
                        icon: '👨‍💼',
                        title: 'Business Analyst',
                        desc: 'Bridge between IT and business objectives'
                    },
                    {
                        icon: '📈',
                        title: 'Systems Analyst',
                        desc: 'Design and improve information systems'
                    },
                    {
                        icon: '💾',
                        title: 'Database Administrator',
                        desc: 'Manage and organize data systems'
                    },
                    {
                        icon: '🤖',
                        title: 'IT Consultant',
                        desc: 'Advise organizations on technology solutions'
                    }
                ]
            },
            'computer-science': {
                title: 'Computer Science',
                icon: '💻',
                color: 'var(--computer-science)',
                percentage: percentage,
                description: `Congratulations ${this.userName}! Your assessment reveals a ${percentage}% alignment with Computer Science, indicating strong logical reasoning and programming aptitude. This foundation specialization covers algorithms, software development, and computational thinking. ${this.userName}'s problem-solving approach and attention to detail are excellent indicators of success in software engineering roles.`,
                match: `${percentage}%`,
                level: this.calculateLevel(percentage),
                growth: this.calculateGrowth(percentage),
                recommendation: `${this.userName} demonstrates exceptional logical thinking and algorithmic understanding. Your coding potential and systematic approach to problem-solving are outstanding assets for software development careers.`,
                courses: [
                    {
                        icon: '⚡',
                        title: 'Data Structures & Algorithms',
                        desc: 'Master fundamental computer science concepts',
                        link: '#'
                    },
                    {
                        icon: '🐍',
                        title: 'Python Programming Mastery',
                        desc: 'Complete Python development course',
                        link: '#'
                    },
                    {
                        icon: '🌐',
                        title: 'Web Development Full Stack',
                        desc: 'Front-end and back-end development',
                        link: '#'
                    }
                ],
                websites: [
                    {
                        icon: '🌐',
                        title: 'freeCodeCamp',
                        desc: 'Free coding tutorials and projects',
                        link: 'https://freecodecamp.org'
                    },
                    {
                        icon: '💻',
                        title: 'LeetCode',
                        desc: 'Practice coding interview questions',
                        link: 'https://leetcode.com'
                    },
                    {
                        icon: '📚',
                        title: 'GeeksforGeeks',
                        desc: 'Computer science portal',
                        link: 'https://geeksforgeeks.org'
                    }
                ],
                books: [
                    {
                        icon: '📖',
                        title: 'Introduction to Algorithms',
                        desc: 'The classic algorithms textbook',
                        link: '#'
                    },
                    {
                        icon: '📗',
                        title: 'Clean Code',
                        desc: 'Best practices for writing quality code',
                        link: '#'
                    }
                ],
                tools: [
                    {
                        icon: '🛠️',
                        title: 'Git & GitHub',
                        desc: 'Version control and collaboration',
                        link: '#'
                    },
                    {
                        icon: '⚙️',
                        title: 'Visual Studio Code',
                        desc: 'Popular code editor',
                        link: '#'
                    }
                ],
                careers: [
                    {
                        icon: '👨‍💻',
                        title: 'Software Developer',
                        desc: 'Design and build software applications'
                    },
                    {
                        icon: '🔍',
                        title: 'Software Engineer',
                        desc: 'Develop and maintain software systems'
                    },
                    {
                        icon: '📱',
                        title: 'Mobile App Developer',
                        desc: 'Create applications for mobile devices'
                    }
                ]
            },
            'cybersecurity': {
                title: 'Cybersecurity',
                icon: '🔒',
                color: 'var(--cybersecurity)',
                percentage: percentage,
                description: `Excellent work, ${this.userName}! Your ${percentage}% compatibility with Cybersecurity demonstrates strong analytical skills and security-minded thinking. This critical specialization focuses on protecting digital assets and ensuring information security. ${this.userName}'s attention to detail and systematic approach are perfect for identifying vulnerabilities and implementing robust security measures.`,
                match: `${percentage}%`,
                level: this.calculateLevel(percentage),
                growth: this.calculateGrowth(percentage),
                recommendation: `${this.userName} shows exceptional potential in threat analysis and security protocols. Your methodical thinking and risk assessment capabilities are highly valuable in cybersecurity roles.`,
                courses: [
                    {
                        icon: '🛡️',
                        title: 'Network Security Fundamentals',
                        desc: 'Learn to protect network infrastructure',
                        link: '#'
                    },
                    {
                        icon: '🔐',
                        title: 'Ethical Hacking & Penetration Testing',
                        desc: 'Offensive security techniques',
                        link: '#'
                    },
                    {
                        icon: '📜',
                        title: 'Security Compliance & Governance',
                        desc: 'Understanding security frameworks',
                        link: '#'
                    }
                ],
                websites: [
                    {
                        icon: '🌐',
                        title: 'Cybrary',
                        desc: 'Free cybersecurity learning resources',
                        link: 'https://cybrary.it'
                    },
                    {
                        icon: '🛡️',
                        title: 'SANS Institute',
                        desc: 'Cybersecurity training and research',
                        link: 'https://sans.org'
                    },
                    {
                        icon: '💡',
                        title: 'OWASP Foundation',
                        desc: 'Web application security resources',
                        link: 'https://owasp.org'
                    }
                ],
                books: [
                    {
                        icon: '📖',
                        title: 'The Web Application Hacker\'s Handbook',
                        desc: 'Comprehensive web security guide',
                        link: '#'
                    },
                    {
                        icon: '📘',
                        title: 'Network Security Essentials',
                        desc: 'Fundamental network protection',
                        link: '#'
                    }
                ],
                tools: [
                    {
                        icon: '🛠️',
                        title: 'Wireshark',
                        desc: 'Network protocol analyzer',
                        link: '#'
                    },
                    {
                        icon: '🔍',
                        title: 'Nmap',
                        desc: 'Network discovery and security auditing',
                        link: '#'
                    }
                ],
                careers: [
                    {
                        icon: '🛡️',
                        title: 'Security Analyst',
                        desc: 'Monitor and protect against threats'
                    },
                    {
                        icon: '🔒',
                        title: 'Penetration Tester',
                        desc: 'Ethical hacking and vulnerability assessment'
                    },
                    {
                        icon: '👨‍💼',
                        title: 'Security Consultant',
                        desc: 'Advise organizations on security measures'
                    }
                ]
            },
            'medical-systems': {
                title: 'Medical Systems',
                icon: '🏥',
                color: 'var(--medical-systems)',
                percentage: percentage,
                description: `Impressive results, ${this.userName}! Your ${percentage}% alignment with Medical Systems highlights your unique combination of technical skills and healthcare understanding. This specialized field integrates technology with medical practices to improve patient care. ${this.userName}'s systematic approach and attention to detail are perfect for developing healthcare solutions that save lives and improve medical outcomes.`,
                match: `${percentage}%`,
                level: this.calculateLevel(percentage),
                growth: this.calculateGrowth(percentage),
                recommendation: `${this.userName} demonstrates excellent potential in healthcare technology integration. Your ability to understand both technical requirements and medical needs positions you perfectly for roles in health informatics.`,
                courses: [
                    {
                        icon: '🏥',
                        title: 'Health Informatics Fundamentals',
                        desc: 'Introduction to healthcare information systems',
                        link: '#'
                    },
                    {
                        icon: '💊',
                        title: 'Electronic Health Records Systems',
                        desc: 'Master EHR implementation and management',
                        link: '#'
                    },
                    {
                        icon: '📊',
                        title: 'Healthcare Data Analytics',
                        desc: 'Data analysis for medical decision making',
                        link: '#'
                    }
                ],
                websites: [
                    {
                        icon: '🌐',
                        title: 'HIMSS Resources',
                        desc: 'Healthcare information management resources',
                        link: 'https://himss.org'
                    },
                    {
                        icon: '🏥',
                        title: 'HealthIT.gov',
                        desc: 'Government health IT resources',
                        link: 'https://healthit.gov'
                    },
                    {
                        icon: '📚',
                        title: 'AMIA',
                        desc: 'American Medical Informatics Association',
                        link: 'https://amia.org'
                    }
                ],
                books: [
                    {
                        icon: '📖',
                        title: 'Health Informatics',
                        desc: 'Comprehensive guide to medical systems',
                        link: '#'
                    },
                    {
                        icon: '📗',
                        title: 'Healthcare Information Systems',
                        desc: 'Practical implementation guide',
                        link: '#'
                    }
                ],
                tools: [
                    {
                        icon: '🛠️',
                        title: 'EPIC Systems',
                        desc: 'Leading EHR software platform',
                        link: '#'
                    },
                    {
                        icon: '💻',
                        title: 'Cerner Millennium',
                        desc: 'Healthcare information platform',
                        link: '#'
                    }
                ],
                careers: [
                    {
                        icon: '👨‍⚕️',
                        title: 'Clinical Informaticist',
                        desc: 'Bridge between IT and clinical staff'
                    },
                    {
                        icon: '🏥',
                        title: 'Health IT Specialist',
                        desc: 'Implement and maintain medical systems'
                    },
                    {
                        icon: '📈',
                        title: 'Healthcare Data Analyst',
                        desc: 'Analyze medical data for insights'
                    }
                ]
            }
        };

        return data[specialization] || data['information-systems'];
    }

    calculateLevel(percentage) {
        const percent = parseInt(percentage);
        if (percent >= 80) return 'Advanced';
        if (percent >= 60) return 'Intermediate';
        if (percent >= 40) return 'Beginner';
        return 'Exploring';
    }

    calculateGrowth(percentage) {
        const percent = parseInt(percentage);
        if (percent >= 70) return 'Very High';
        if (percent >= 50) return 'High';
        if (percent >= 30) return 'Moderate';
        return 'Developing';
    }

    setupEventListeners() {
        // Tab switching
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.addEventListener('click', () => {
                this.switchTab(btn.dataset.tab);
            });
        });

        // Download button
        document.getElementById('downloadSpecialization').addEventListener('click', () => {
            this.downloadResources();
        });
    }

    switchTab(tabName) {
        // Update active tab button
        document.querySelectorAll('.tab-btn').forEach(btn => {
            btn.classList.remove('active');
        });
        document.querySelector(`[data-tab="${tabName}"]`).classList.add('active');

        // Update active tab content
        document.querySelectorAll('.tab-content').forEach(content => {
            content.classList.remove('active');
        });
        document.getElementById(`${tabName}Tab`).classList.add('active');
    }

    updateUI() {
        if (!this.specializationData) return;

        // Update header with user name
        document.getElementById('specializationIcon').textContent = this.specializationData.icon;
        document.getElementById('specializationTitle').textContent = this.specializationData.title;
        document.getElementById('specializationSubtitle').textContent = `Personalized report for ${this.userName}`;
        document.getElementById('percentageValue').textContent = this.specializationData.match;


        // Update info cards
        document.getElementById('matchValue').textContent = this.specializationData.match;
        document.getElementById('levelValue').textContent = this.specializationData.level;
        document.getElementById('growthValue').textContent = this.specializationData.growth;

        // Update description with user name
        document.getElementById('specializationDescription').innerHTML = `
            <p>${this.specializationData.description}</p>
            <div class="recommendation-box">
                <h4>🎯 Personalized Recommendation for ${this.userName}:</h4>
                <p>${this.specializationData.recommendation}</p>
            </div>
        `;

        // Update resources
        this.updateResources('courses', this.specializationData.courses);
        this.updateResources('websites', this.specializationData.websites);
        this.updateResources('books', this.specializationData.books);
        this.updateResources('tools', this.specializationData.tools);

        // Update careers
        this.updateCareers(this.specializationData.careers);

        // Update background color based on specialization
        this.updateThemeColor();
    }

    updateResources(type, resources) {
        const grid = document.getElementById(`${type}Grid`);
        if (!grid) return;

        grid.innerHTML = resources.map(resource => `
            <div class="resource-card">
                <div class="resource-icon">${resource.icon}</div>
                <h3 class="resource-title">${resource.title}</h3>
                <p class="resource-desc">${resource.desc}</p>
                <a href="${resource.link}" class="resource-link" target="_blank">Learn More</a>
            </div>
        `).join('');
    }

    updateCareers(careers) {
        const grid = document.getElementById('careerGrid');
        if (!grid) return;

        grid.innerHTML = careers.map(career => `
            <div class="career-card">
                <div class="career-icon">${career.icon}</div>
                <h3 class="career-title">${career.title}</h3>
                <p class="career-desc">${career.desc}</p>
            </div>
        `).join('');
    }

    updateThemeColor() {
        // You can add theme color updates here if needed
        document.documentElement.style.setProperty('--current-specialization', this.specializationData.color);
    }

    downloadResources() {
        this.showNotification(`📥 Preparing personalized resources for ${this.userName}...`, 'info');

        setTimeout(() => {
            this.showNotification(`✅ Resources downloaded successfully for ${this.userName}!`, 'success');
        }, 2000);
    }

    showError(message) {
        document.body.innerHTML = `
            <div class="error-container">
                <div class="error-icon">⚠️</div>
                <h2>Error Loading Specialization</h2>
                <p>${message}</p>
                <button onclick="window.history.back()" class="btn-action btn-back">← Go Back</button>
            </div>
        `;
    }

    showNotification(message, type = 'info') {
        // Remove existing notification
        const existingNotification = document.querySelector('.notification');
        if (existingNotification) {
            existingNotification.remove();
        }

        // Create new notification
        const notification = document.createElement('div');
        notification.className = `notification notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            background: ${type === 'error' ? 'linear-gradient(135deg, #ff6b6b, #ee5a52)' :
                type === 'success' ? 'linear-gradient(135deg, #51cf66, #40c057)' :
                    'linear-gradient(135deg, var(--beige), var(--purple))'};
            color: white;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.3);
            z-index: 1000;
            transform: translateX(100%);
            transition: transform 0.3s ease;
            font-weight: 600;
        `;

        document.body.appendChild(notification);

        // Animate in
        setTimeout(() => {
            notification.style.transform = 'translateX(0)';
        }, 100);

        // Auto remove after 3 seconds
        setTimeout(() => {
            notification.style.transform = 'translateX(100%)';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.remove();
                }
            }, 300);
        }, 3000);
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', function () {
    window.specializationDetails = new SpecializationDetails();
});