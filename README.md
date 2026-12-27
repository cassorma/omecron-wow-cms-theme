# Glacial Reach WoW CMS Theme

A professional, institutional-grade WordPress theme designed for the **AzerothCore CMS**. This theme transforms the standard CMS into a high-end player portal, focusing on a professional aesthetic and deep integration with the AzerothCore 3.3.5a game server.

## 🌟 Key Features

### 🎨 Institutional Visual Identity
- **Professional Design**: A cohesive Navy and Glassmorphism aesthetic designed for corporate-level presentation.
- **Responsive Layout**: Fully fluid design that ensures a professional experience across desktop, tablet, and mobile.
- **Consistent Branding**: Integrated headers and footers with institutional typography, high-contrast visibility, and a custom-designed Omega favicon.

### 🚀 Seamless Onboarding
- **Custom Login Portal**: A dedicated `/login` page with AJAX authentication to bypass default WordPress redirect loops.
- **Advanced Registration**: A customized `/register` flow that utilizes the **AzerothCore SOAP API** to create game accounts instantly with correct salts and verifiers.
- **User Experience**: Zero-refresh registration and login for a modern, app-like feel.

### 🛠️ Enhanced User Dashboard (`/my-account`)
The theme replaces the default WooCommerce dashboard with a specialized Game Profile:
- **Real-Time Stats**: Direct PDO integration to pull Realm names, GM levels, and account status without server overhead.
- **Character Management**: 
  - Dynamic character listing with class-specific iconography.
  - Drag-and-drop style character ordering.
- **Self-Service Tools**: 
  - **Get Unstuck**: Direct database coordinate resets to rescue trapped characters.
  - **Return Mail**: Force-return all mail to the mailbox.
  - **Hearthstone**: Instant teleport to the home bind point.
- **Security Center**: Integrated connection logs showing recent IP addresses and login timestamps.

### 🔐 Security & Management
- **Secure Password Recovery**: A full self-service password reset flow utilizing unique, time-limited tokens delivered via SMTP (ProtonMail) and synchronized via SOAP API.
- **MFA Integration**: Built-in support for TOTP (Google Authenticator) setup and verification.
- **Account Integrity**: Enforced password complexity policies and restriction on repeated passwords (last 5).
- **SOAP Synchronization**: All password and email changes are synchronized in real-time between WordPress and the AzerothCore `acore_auth` database.

### 🛡️ Server-Side Integration
- **Core Stability**: Regular clean rebuilds of the AzerothCore core to ensure the latest stability and security patches.
- **Anti-Cheat System**: Integrated official AzerothCore anti-cheat module to ensure fair play and movement verification.
- **Infrastructure Automation**: Custom systemd services for Wake-on-Packet and automated sleep monitoring to optimize resource usage.

## 🗺️ Roadmap

- [ ] **Front-end Character Armory**: Create a detailed armory page showing character achievements, accessible via a link in the 'My Characters' chart.

## ⚙️ Installation & Setup

### Prerequisites
- **AzerothCore CMS**: This theme is built specifically for the ACore CMS framework.
- **SOAP API**: The WorldServer must have the SOAP server enabled and configured.

### Installation
1. Clone or upload this theme to your WordPress directory:
   `/wp-content/themes/acore-development/`
2. Activate the theme via the WordPress Dashboard (**Appearance > Themes**).
3. Configure your SOAP credentials in the CMS Admin Panel to enable Game Server synchronization.

## 🏗️ Technical Architecture
- **Data Access**: Uses a hybrid approach—direct PDO connections for read-heavy profile data (performance) and SOAP API for write-heavy account operations (security/integrity).
- **Frontend**: Vanilla JS and CSS3 with a focus on minimal dependencies and maximum speed.
- **Routing**: Custom `template_include` logic to map professional URLs (e.g., `/login`, `/register`) to specific theme templates.

---
© 2026 Glacial Reach. Professional IT Services & Gaming Infrastructure.
