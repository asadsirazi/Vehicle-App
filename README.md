# Vehicle Listing App

A dynamic Vehicle Listing application built with PHP OOP (Object-Oriented Programming) concepts, featuring a modern Bootstrap UI and comprehensive CRUD operations.

## 🚗 Features

- **CRUD Operations**: Create, Read, Update, Delete vehicles
- **Modal View**: Beautiful modal popup to view vehicle details
- **Search & Filter**: Real-time search and sorting functionality
- **Responsive Design**: Bootstrap-based responsive interface
- **OOP Architecture**: Clean PHP OOP implementation with MVC pattern
- **Data Validation**: Client and server-side validation
- **JSON Storage**: File-based JSON data storage
- **Modern UI**: Clean, professional interface with icons

## 🛠️ Tech Stack

- **Backend**: PHP 8.2+ with OOP concepts
- **Frontend**: HTML5, CSS3, JavaScript (ES6+)
- **Framework**: Bootstrap 5.3.3
- **Icons**: Bootstrap Icons
- **Data Storage**: JSON file
- **Server**: PHP Built-in Development Server / Apache (XAMPP)

## 📁 Project Structure

```
Vehicle_Listing_App/
├── app/
│   ├── controller/
│   │   ├── FileHandlerController.php    # File operations trait
│   │   ├── Router.php                   # Request routing handler
│   │   ├── VehicleActionsController.php # CRUD interface
│   │   ├── VehicleBaseController.php    # Abstract base controller
│   │   └── VehicleManagerController.php # Main vehicle controller
│   └── model/
│       └── Vehicle.php                  # Vehicle model class
├── data/
│   └── vehicles.json                    # JSON data storage
├── public/
│   ├── index.php                        # Main entry point
│   └── views/
│       ├── create.php                   # Add vehicle form
│       ├── delete.php                   # Delete confirmation
│       ├── footer.php                   # Footer template
│       ├── header.php                   # Header template
│       ├── index_content.php            # Main listing view
│       ├── update.php                   # Edit vehicle form
│       └── view.php                     # Vehicle detail view
├── vendor/                              # Composer dependencies
├── .gitignore
├── composer.json                        # Composer configuration
├── composer.lock                        # Composer lock file
└── README.md                            # This file
```

## 🚀 Installation

### Prerequisites

- PHP 8.2 or higher
- Composer
- Web server (Apache/Nginx) or PHP built-in server

### Setup Steps

1. **Clone the repository**
   ```bash
   git clone https://github.com/asadsirazi/Vehicle-App.git
   cd Vehicle-App
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Start the server**
   
   **Option A: PHP Built-in Server**
   ```bash
   cd public
   php -S localhost:8000
   ```
   
   **Option B: XAMPP/Apache**
   - Place the project in your `htdocs` folder
   - Access via `http://localhost/Vehicle_Listing_App/public/`

4. **Access the application**
   Open your browser and navigate to:
   - Built-in server: `http://localhost:8000`
   - XAMPP: `http://localhost/Vehicle_Listing_App/public/`

## 💻 Usage

### Main Features

1. **View Vehicles**: Browse all vehicles in a card-based layout
2. **Add Vehicle**: Click "Add Vehicle" to create new entries
3. **View Details**: Click "View" button for modal popup with details
4. **Edit Vehicle**: Click "Edit" to modify vehicle information
5. **Delete Vehicle**: Click "Delete" with confirmation dialog
6. **Search**: Use the search bar to filter by name or type
7. **Sort**: Sort by name or price (ascending/descending)

### API Endpoints

- `GET /` - Main vehicle listing page
- `GET /?action=create` - Add vehicle form
- `POST /?action=create` - Process new vehicle creation
- `GET /?action=update&id={id}` - Edit vehicle form
- `POST /?action=update&id={id}` - Process vehicle update
- `GET /?action=delete&id={id}` - Delete confirmation page
- `POST /?action=delete&id={id}` - Process vehicle deletion
- `GET /?action=view&id={id}` - Vehicle detail page
- `GET /?action=api_get_vehicle&id={id}` - JSON API for vehicle data

## 🏗️ Architecture

### OOP Design Patterns

- **MVC Pattern**: Model-View-Controller separation
- **Repository Pattern**: Data access through VehicleManager
- **Trait Usage**: File handling operations
- **Interface Implementation**: CRUD operations contract
- **Abstract Classes**: Base controller functionality

### Key Classes

- **`Vehicle`**: Model class with validation and data handling
- **`VehicleManagerController`**: Main business logic controller
- **`Router`**: Request routing and action handling
- **`FileHandlerController`**: Trait for JSON file operations

## 📊 Database Schema

The application uses JSON file storage with the following structure:

```json
[
  {
    "id": 1,
    "name": "BMW X5",
    "type": "SUV", 
    "price": 65000,
    "image": "https://example.com/image.jpg"
  }
]
```

## 🎨 UI Components

- **Vehicle Cards**: Grid-based responsive layout
- **Modal Popup**: Bootstrap modal for vehicle details
- **Form Validation**: Real-time client-side validation
- **Search/Filter**: Live filtering and sorting
- **Loading States**: Spinner animations during data fetch
- **Error Handling**: User-friendly error messages

## 🔧 Development

### Adding New Features

1. **Model Changes**: Update `Vehicle.php` for new properties
2. **Controller Logic**: Modify `VehicleManagerController.php`
3. **Routing**: Add new actions in `Router.php`
4. **Views**: Create/update view files in `public/views/`

### Code Style

- Follow PSR-4 autoloading standards
- Use camelCase for methods and variables
- Include proper documentation and comments
- Implement error handling and validation

## 🤝 Contributing

1. Fork the repository
2. Create a feature branch (`git checkout -b feature/AmazingFeature`)
3. Commit your changes (`git commit -m 'Add some AmazingFeature'`)
4. Push to the branch (`git push origin feature/AmazingFeature`)
5. Open a Pull Request

## 📝 License

This project is open source and available under the [MIT License](LICENSE).

## 👨‍💻 Author

**Asad Sirazi**
- GitHub: [@asadsirazi](https://github.com/asadsirazi)
- Facebook: [Asad Sirazi](https://facebook.com/asadsirazi)

## 🙏 Acknowledgments

- Bootstrap team for the excellent CSS framework
- PHP community for best practices and patterns
- All contributors who help improve this project

---

Made with ❤️ by [Asad Sirazi](https://github.com/asadsirazi)
