# 📱 API التطبيق الجوال للموظفين - MERP

## 📋 نظرة عامة

API مخصص للتطبيق الجوال للموظفين يتيح لهم:
- تسجيل الدخول بكود الشركة + البريد الإلكتروني + كلمة المرور
- الاطلاع على بياناتهم الشخصية
- تسجيل الحضور والانصراف
- الاطلاع على سجلات الحضور
- الاطلاع على رصيد الإجازات
- الاطلاع على الطلبات
- إرسال إيميلات للموارد البشرية
- الاطلاع على بيانات العقد

---

## 🔐 المصادقة (Authentication)

### تسجيل الدخول
**POST** `/api/mobile/employee/login`

**Request Body:**
```json
{
    "company_code": "COMP001",
    "email": "employee@example.com",
    "password": "password123"
}
```

**Response (Success):**
```json
{
    "success": true,
    "message": "تم تسجيل الدخول بنجاح",
    "data": {
        "token": "1|xxxxxxxxxxxxx",
        "user": {
            "id": 1,
            "name": "أحمد محمد",
            "email": "employee@example.com"
        },
        "employee": {
            "id": "uuid",
            "employee_number": "EMP001",
            "full_name": "أحمد محمد",
            "department": "الموارد البشرية",
            "position": "موظف"
        },
        "tenant": {
            "id": "uuid",
            "name": "اسم الشركة",
            "company_code": "COMP001"
        }
    }
}
```

**استخدام الـ Token:**
أضف الـ token في header:
```
Authorization: Bearer {token}
```

---

## 📊 Endpoints المتاحة

### 1. بيانات الموظف الشخصية
**GET** `/api/mobile/employee/profile`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "employee": {
            "id": "uuid",
            "employee_number": "EMP001",
            "first_name": "أحمد",
            "last_name": "محمد",
            "full_name": "أحمد محمد",
            "email": "employee@example.com",
            "phone": "0501234567",
            "national_id": "1234567890",
            "birth_date": "1990-01-01",
            "gender": "male",
            "nationality": "SA",
            "marital_status": "single",
            "address": "الرياض",
            "city": "الرياض",
            "photo_path": "/photos/employee.jpg",
            "department": {
                "id": "uuid",
                "name": "الموارد البشرية"
            },
            "position": {
                "id": "uuid",
                "title": "موظف"
            },
            "manager": {
                "id": "uuid",
                "name": "مدير الموارد البشرية"
            },
            "hire_date": "2020-01-01",
            "employment_status": "active",
            "employment_type": "permanent",
            "is_active": true
        }
    }
}
```

---

### 2. تسجيل الحضور/الانصراف
**POST** `/api/mobile/employee/attendance/check`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body (Optional - GPS):**
```json
{
    "latitude": 24.7136,
    "longitude": 46.6753
}
```

**Response:**
```json
{
    "success": true,
    "action": "check_in",
    "message": "تم تسجيل الحضور بنجاح في 09:00:00",
    "data": {
        "attendance": {
            "check_in": "09:00:00",
            "check_out": null,
            "status": "present",
            "late_minutes": 0,
            "working_hours": 0
        }
    }
}
```

---

### 3. سجلات الحضور
**GET** `/api/mobile/employee/attendance/records?month=1&year=2024`

**Headers:**
```
Authorization: Bearer {token}
```

**Query Parameters:**
- `month` (optional): رقم الشهر (1-12) - افتراضي: الشهر الحالي
- `year` (optional): السنة - افتراضي: السنة الحالية

**Response:**
```json
{
    "success": true,
    "data": {
        "month": 1,
        "year": 2024,
        "records": [
            {
                "date": "2024-01-01",
                "check_in": "09:00:00",
                "check_out": "17:00:00",
                "status": "present",
                "late_minutes": 0,
                "working_hours": 480,
                "overtime_minutes": 0
            }
        ],
        "summary": {
            "total_days": 22,
            "present_days": 20,
            "late_days": 2,
            "absent_days": 0,
            "total_working_hours": 9600
        }
    }
}
```

---

### 4. رصيد الإجازات
**GET** `/api/mobile/employee/leave/balance`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "annual_balance": 21,
        "used_leaves": 5,
        "remaining_balance": 16,
        "year": 2024
    }
}
```

---

### 5. الطلبات (الإجازات)
**GET** `/api/mobile/employee/requests`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "requests": [
            {
                "id": "uuid",
                "type": "leave",
                "leave_type": "annual",
                "start_date": "2024-01-15",
                "end_date": "2024-01-20",
                "days": 6,
                "status": "approved",
                "reason": "إجازة سنوية",
                "created_at": "2024-01-10 10:00"
            }
        ]
    }
}
```

---

### 6. إرسال إيميل للموارد البشرية
**POST** `/api/mobile/employee/email/send`

**Headers:**
```
Authorization: Bearer {token}
```

**Request Body:**
```json
{
    "subject": "استفسار عن الإجازات",
    "message": "أريد الاستفسار عن رصيد الإجازات المتبقي..."
}
```

**Response:**
```json
{
    "success": true,
    "message": "تم إرسال الرسالة بنجاح"
}
```

---

### 7. بيانات العقد
**GET** `/api/mobile/employee/contract`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "data": {
        "contract": {
            "id": "uuid",
            "contract_number": "CONT001",
            "start_date": "2020-01-01",
            "end_date": "2025-01-01",
            "salary": 10000,
            "currency": "SAR",
            "employment_type": "permanent",
            "job_title": "موظف",
            "department": "الموارد البشرية",
            "status": "active",
            "notes": "ملاحظات العقد"
        }
    }
}
```

---

### 8. تسجيل الخروج
**POST** `/api/mobile/employee/logout`

**Headers:**
```
Authorization: Bearer {token}
```

**Response:**
```json
{
    "success": true,
    "message": "تم تسجيل الخروج بنجاح"
}
```

---

## 🔒 الأمان

1. **جميع الـ endpoints (عدا login) تتطلب authentication**
2. **استخدم HTTPS في الإنتاج**
3. **الـ token صالح حتى يتم تسجيل الخروج أو انتهاء صلاحيته**

---

## 📝 ملاحظات مهمة

1. **تقييد الوصول:**
   - صفحة HR على الويب مخصصة للمدير فقط
   - الموظفون يستخدمون التطبيق الجوال فقط

2. **كود الشركة:**
   - يجب أن يكون كود الشركة صحيحاً
   - الشركة يجب أن تكون نشطة

3. **البريد الإلكتروني:**
   - يجب أن يكون مرتبطاً بالشركة
   - المستخدم يجب أن يكون نشطاً

4. **سجل الموظف:**
   - يجب أن يكون هناك سجل موظف مرتبط بالحساب
   - يمكن البحث بالبريد الإلكتروني أو user_id

---

## 🧪 أمثلة الاستخدام

### JavaScript/React Native
```javascript
// تسجيل الدخول
const login = async (companyCode, email, password) => {
    const response = await fetch('http://127.0.0.1:8000/api/mobile/employee/login', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            company_code: companyCode,
            email: email,
            password: password
        })
    });
    
    const data = await response.json();
    if (data.success) {
        // حفظ الـ token
        await AsyncStorage.setItem('token', data.data.token);
        return data.data;
    }
    throw new Error(data.message);
};

// تسجيل الحضور
const checkIn = async (token, latitude, longitude) => {
    const response = await fetch('http://127.0.0.1:8000/api/mobile/employee/attendance/check', {
        method: 'POST',
        headers: {
            'Authorization': `Bearer ${token}`,
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            latitude: latitude,
            longitude: longitude
        })
    });
    
    return await response.json();
};
```

---

## ✅ تم التنفيذ

- ✅ تقييد وصول HR للمدير فقط
- ✅ API للتطبيق الجوال
- ✅ تسجيل دخول بكود الشركة + email + password
- ✅ بيانات الموظف
- ✅ تسجيل الحضور/الانصراف مع GPS
- ✅ سجلات الحضور
- ✅ رصيد الإجازات
- ✅ الطلبات
- ✅ إرسال إيميلات
- ✅ بيانات العقد


