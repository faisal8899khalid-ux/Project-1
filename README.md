# 🏠 Housekeeping Management System

A comprehensive Laravel-based web application for managing housekeeping operations in hospitality businesses. Features role-based access control, digital checklists, photo verification, and real-time progress tracking.

## ✨ Features

- **🏢 Property Management**: Organize multiple properties with detailed room and task configurations
- **👥 Team Management**: Assign housekeepers with role-based access control (Admin, Owner, Housekeeper)
- **📅 Smart Scheduling**: Calendar-based assignment system with automated reminders
- **📸 Photo Verification**: Capture and timestamp photos for task completion verification
- **📊 Analytics & Reports**: Comprehensive reporting with performance metrics
- **📱 Mobile Ready**: Fully responsive design for smartphones and tablets
- **🔐 Secure**: Role-based authentication and data protection

## 🚀 Quick Start

### Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js & npm
- MySQL 5.7+ or MariaDB 10.3+
- Web server (Apache/Nginx)

### Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd housekeeping-system
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database configuration**
   Update your `.env` file with database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=housekeeper
   DB_USERNAME=root
   DB_PASSWORD=your_password
   ```

6. **Run migrations and seeders**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

7. **Build assets**
   ```bash
   npm run build
   ```

8. **Start the development server**
   ```bash
   php artisan serve
   ```

## 🌐 Deployment

### Railway Deployment

This project includes a production-ready Dockerfile. Railway will build and run it automatically.

1. Connect your repository to Railway
2. Add a database plugin (MySQL or PostgreSQL) and note the provided variables
3. Set environment variables:
   - `APP_ENV=production`
   - `APP_DEBUG=false`
   - `APP_URL=https://<your-app>.railway.app`
   - `APP_KEY` (required; generate with `php -r "echo 'base64:'.base64_encode(random_bytes(32));"`)
   - Database variables from the Railway plugin (e.g. `DB_HOST`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`, `DB_CONNECTION`)
4. Deploy: Railway will build the Docker image and run the container. The container entrypoint runs migrations and caches automatically.

### Traditional Server Deployment

Option A: Docker (recommended)

- Ensure Docker is installed
- Build and run: `docker compose up -d --build`
- App is available at http://localhost:8000

Option B: Native (Apache/Nginx + PHP-FPM)

1. Upload files to your server
2. Set up web server to point to the `public` directory (see `deploy/nginx.conf` example)
3. Configure environment:
   ```bash
   cp .env.example .env
   # Edit .env with production values
   export APP_KEY=base64:... # or set in .env
   ```
4. Run deployment script:
   ```bash
   bash deploy.sh
   ```

### Docker Deployment

1. **Build and run with Docker Compose**:
   ```bash
   docker-compose up -d
   ```

2. **Access the application** at `http://localhost:8000`

## 🔧 Configuration

### Environment Variables

Key environment variables to configure:

```env
APP_NAME="Housekeeping System"
APP_ENV=production
APP_DEBUG=false
APP_URL=https://your-domain.com

DB_CONNECTION=mysql
DB_HOST=your-db-host
DB_PORT=3306
DB_DATABASE=housekeeper
DB_USERNAME=your-username
DB_PASSWORD=your-password

MAIL_MAILER=smtp
MAIL_HOST=your-smtp-host
MAIL_PORT=587
MAIL_USERNAME=your-email
MAIL_PASSWORD=your-password
MAIL_ENCRYPTION=tls
```

### File Permissions

Ensure proper permissions for Laravel:
```bash
chmod -R 755 storage
chmod -R 755 bootstrap/cache
```

## 👥 User Roles

### Admin
- Full system access
- User management
- Property and task configuration
- Activity logs and reports

### Owner
- Property management
- Housekeeper assignments
- Checklist monitoring
- Calendar scheduling

### Housekeeper
- View assigned tasks
- Complete checklists
- Photo uploads
- Progress tracking

## 📱 Mobile Responsiveness

The application is fully responsive and optimized for:
- 📱 Mobile phones (320px+)
- 📱 Tablets (768px+)
- 💻 Desktop (1024px+)

## 🔒 Security Features

- Role-based access control (RBAC)
- CSRF protection
- SQL injection prevention
- XSS protection
- Secure file uploads
- Password hashing

## 🛠️ Development

### Running Tests
```bash
php artisan test
```

### Code Style
```bash
./vendor/bin/pint
```

### Asset Compilation
```bash
# Development
npm run dev

# Production
npm run build
```

## 📊 Database Schema

The application includes the following main tables:
- `users` - User accounts with roles
- `properties` - Property information
- `rooms` - Room configurations
- `tasks` - Task definitions
- `assignments` - Housekeeper assignments
- `checklists` - Completed checklists with photos
- `activity_logs` - System activity tracking

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📄 License

This project is licensed under the MIT License.

## 🆘 Support

For support and questions:
- Create an issue in the repository
- Contact the development team

## 🎯 Roadmap

- [ ] Mobile app (React Native)
- [ ] Advanced analytics dashboard
- [ ] Integration with property management systems
- [ ] Multi-language support
- [ ] Advanced reporting features

---

**Built with ❤️ using Laravel 10, Bootstrap 5, and modern web technologies.**