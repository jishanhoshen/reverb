# Mobile-Based Chat System with Laravel Reverb

A real-time chat system that allows users to connect and communicate using their mobile numbers without authentication. Built with Laravel Reverb for WebSocket functionality.

## 🚀 Features

- **Mobile Number Based Connection**: Users connect using their mobile numbers
- **Real-time Messaging**: Instant message delivery via WebSocket
- **No Authentication Required**: Simple mobile number-based system
- **Direct Messaging**: Send messages to specific mobile numbers
- **Modern UI**: Clean, responsive chat interface

## 📋 Prerequisites

- PHP 8.1 or higher
- Composer
- Node.js and npm
- MySQL database
- Laravel 11.x

## 🛠️ Installation

### 1. Clone and Setup

```bash
# Navigate to the project directory
cd /path/to/your/project

# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 2. Environment Configuration

Copy the `.env.example` file and configure your environment:

```bash
cp .env.example .env
```

Update the following variables in your `.env` file:

```env
# Database Configuration
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=your_database_name
DB_USERNAME=your_username
DB_PASSWORD=your_password

# Broadcasting Configuration
BROADCAST_CONNECTION=reverb

# Reverb Configuration
REVERB_APP_ID=614954
REVERB_APP_KEY=idmqd5u7pcpy0pam4a2z
REVERB_APP_SECRET=ijnougbj6uygizjvi1xx
REVERB_HOST=127.0.0.1
REVERB_PORT=4090
REVERB_SCHEME=http
REVERB_SERVER_HOST=127.0.0.1
REVERB_SERVER_PORT=4090

# Frontend Configuration
VITE_REVERB_APP_KEY="${REVERB_APP_KEY}"
VITE_REVERB_HOST="${REVERB_HOST}"
VITE_REVERB_PORT="${REVERB_PORT}"
VITE_REVERB_SCHEME="${REVERB_SCHEME}"
```

### 3. Application Setup

```bash
# Generate application key
php artisan key:generate

# Run database migrations
php artisan migrate

# Build frontend assets (optional)
npm run build
```

## 🚀 Running the Application

### 1. Start Laravel Development Server

```bash
# Start Laravel server on port 8001
php artisan serve --port=8001
```

### 2. Start Laravel Reverb WebSocket Server

```bash
# Start Reverb server on port 4090
php artisan reverb:start
```

**Alternative with custom configuration:**
```bash
REVERB_HOST=127.0.0.1 REVERB_PORT=4090 REVERB_SCHEME=http php artisan reverb:start
```

### 3. Access the Application

- **Laravel App**: http://localhost:8001
- **WebSocket Server**: ws://127.0.0.1:4090
- **Frontend Chat**: Open `frontend/index.html` in your browser

## 📱 How to Use

### 1. Open the Chat Interface

Open the `frontend/index.html` file in your web browser.

### 2. Configure Mobile Numbers

- **Your Mobile Number**: Enter your mobile number (e.g., 01757808214)
- **Chat With**: Enter the target mobile number (e.g., 01757808215)
- Click **"Start Chat"**

### 3. Start Messaging

- Type your message in the input field
- Press Enter or click the send button
- Messages will appear in real-time

## 🔧 Configuration

### Frontend Configuration

Update the configuration in `frontend/index.html`:

```javascript
const config = {
    baseUrl: 'http://localhost:8001', // Laravel app URL
    socketUrl: '127.0.0.1', // Reverb server host
    socketPort: 4090, // Reverb server port
    pusherKey: 'idmqd5u7pcpy0pam4a2z', // Reverb app key
    pusherCluster: 'mt1'
};
```

### Backend Configuration

#### Broadcasting Configuration (`config/broadcasting.php`)

The system is configured to use Laravel Reverb:

```php
'reverb' => [
    'driver' => 'reverb',
    'key' => env('REVERB_APP_KEY'),
    'secret' => env('REVERB_APP_SECRET'),
    'app_id' => env('REVERB_APP_ID'),
    'options' => [
        'host' => env('REVERB_HOST', '127.0.0.1'),
        'port' => env('REVERB_PORT', 4090),
        'scheme' => env('REVERB_SCHEME', 'http'),
        'useTLS' => env('REVERB_SCHEME', 'http') === 'https',
    ],
],
```

## 📡 API Endpoints

### Chat API

- **POST** `/api/chat/send` - Send a message
  ```json
  {
    "message": "Hello!",
    "from_mobile": "01757808214",
    "to_mobile": "01757808215"
  }
  ```

- **GET** `/api/chat/history` - Get chat history (placeholder)

### Test Endpoints

- **GET** `/broadcast` - Test broadcast functionality

## 🏗️ Project Structure

```
reverb/
├── app/
│   ├── Events/
│   │   └── MessageEvent.php          # Message broadcasting event
│   └── Http/Controllers/
│       └── Controller.php            # Chat API controller
├── config/
│   ├── broadcasting.php              # Broadcasting configuration
│   └── reverb.php                    # Reverb server configuration
├── routes/
│   ├── web.php                       # Web routes
│   └── api.php                       # API routes
├── frontend/
│   └── index.html                    # Chat interface
└── README.md                         # This file
```

## 🔍 Troubleshooting

### Common Issues

#### 1. WebSocket Connection Failed

**Symptoms**: "Socket server unavailable" or connection errors

**Solutions**:
- Ensure Reverb server is running: `php artisan reverb:start`
- Check if port 4090 is available: `netstat -tlnp | grep :4090`
- Verify Reverb configuration in `.env`

#### 2. Messages Not Received

**Symptoms**: Messages sent but not received

**Solutions**:
- Check browser console for WebSocket connection logs
- Verify channel subscription: Look for "Successfully subscribed to mobile chat channel"
- Check Laravel logs: `tail -f storage/logs/laravel.log`

#### 3. CSRF Token Errors

**Symptoms**: 419 CSRF token mismatch

**Solutions**:
- API routes are configured without CSRF protection
- Ensure you're using the correct API endpoints

#### 4. Port Conflicts

**Symptoms**: Server won't start or connection refused

**Solutions**:
- Change ports in configuration if needed
- Update both Laravel server and Reverb server ports
- Update frontend configuration accordingly

### Debugging

#### Enable Debug Logging

Add to your `.env` file:
```env
LOG_LEVEL=debug
REVERB_DEBUG=true
```

#### Check Server Status

```bash
# Check if Laravel server is running
curl http://localhost:8001

# Check if Reverb server is running
curl http://127.0.0.1:4090

# Check Laravel logs
tail -f storage/logs/laravel.log
```

## 🚀 Production Deployment

### 1. Environment Setup

```bash
# Set production environment
APP_ENV=production
APP_DEBUG=false

# Use HTTPS for Reverb
REVERB_SCHEME=https
REVERB_PORT=443
```

### 2. Server Configuration

- Use a reverse proxy (Nginx/Apache) for Laravel app
- Configure SSL certificates for HTTPS
- Set up proper firewall rules
- Use process manager (PM2, Supervisor) for Reverb server

### 3. Security Considerations

- Implement rate limiting
- Add input validation
- Use HTTPS in production
- Consider adding authentication for production use

## 📝 Development

### Adding New Features

1. **New Message Types**: Extend `MessageEvent.php`
2. **Database Storage**: Add message persistence
3. **User Management**: Add user authentication
4. **File Sharing**: Add file upload functionality

### Testing

```bash
# Run tests
php artisan test

# Test WebSocket connection
curl http://localhost:8001/broadcast
```

## 📄 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch
3. Commit your changes
4. Push to the branch
5. Create a Pull Request

## 📞 Support

For support and questions:
- Check the troubleshooting section
- Review Laravel Reverb documentation
- Check browser console for errors
- Review Laravel logs for server-side issues

---

**Happy Chatting! 🎉**