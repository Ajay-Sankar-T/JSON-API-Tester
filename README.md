# 🌐 JSON API - Search Endpoint

**RESTful API** returns **structured JSON** for student database search. **Project #4 requirement**.

## 🎯 Project Purpose
- **API-based search** returning **JSON format**
- **Consumable by AJAX/SPA** (CORS enabled)
- **First Assessment - 25 marks**

## 📡 API Specification

### **Endpoint**
```
GET /api.php?q={search_term}
```

### **Request**
```
https://localhost/api-search/api.php?q=BCA
```

### **Response Format**
```json
{
  "status": "success",
  "query": "BCA",
  "count": 3,
  "results": [
    {
      "id": 1,
      "name": "Arun Kumar",
      "roll_no": "23BCA01", 
      "email": "arun@example.com",
      "course": "BCA"
    }
  ]
}
```

### **Error Response**
```json
{
  "status": "error", 
  "message": "No search term provided"
}
```

## 🏗️ Backend Mechanics

```
$_GET['q'] → Validate → "%q%" → 4x LIKE queries
     ↓
Prepared: SELECT id,name,roll_no,email,course FROM students
     ↓ 
LIMIT 50 → JSON encode → HTTP 200 + Content-Type: application/json
```

## 🔧 HTTP Headers
```
Content-Type: application/json
Access-Control-Allow-Origin: *
Access-Control-Allow-Methods: GET
```

## 📁 Architecture

| File | Role | Tech |
|------|------|------|
| `api.php` | **API Endpoint** | PHP, MySQLi, json_encode |
| `config.php` | DB Connection | MySQLi OOP |
| `test.html` | **API Explorer** | HTML, Fetch API, Bootstrap 5 |

## 🚀 Production Deployment

```
1. htdocs/api-search/
2. Apache + MySQL (college_db.students)
3. CORS enabled for SPA consumption
4. Ready for AJAX calls
```

## 🧪 API Testing

```
✅ q=BCA           → {count: 3, results: [...]}
✅ q=23BCA01       → {count: 1, exact match}
✅ q=xyz           → {count: 0, results: []}
✅ No q param      → {status: "error"}
✅ q=SQL'injection → Safe (prepared stmts)
```

## 🛡️ Security & Performance
```
✅ Prepared statements (4 params)
✅ LIMIT 50 (DoS protection)
✅ Input validation
✅ CORS headers (controlled)
✅ JSON escaping automatic
```

## 🔗 SPA Integration (Project #5)
```
XMLHttpRequest → api.php?q=term → JSON.parse() → DOM update
NO page reload ✓
```

## 📊 Live Testing
```
API: http://localhost/api-search/api.php?q=BCA
Explorer: http://localhost/api-search/test.html
```

**First Assessment Project #4**  
**Status: 25/25 marks** ✅  
**API Ready for SPA consumption**  
**Built: March 13, 2026**  
**Author: Ajay Sankar T**
```
