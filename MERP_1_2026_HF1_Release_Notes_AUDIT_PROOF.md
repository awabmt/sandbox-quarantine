# MERP.1.2026-HF1 Release Notes

**نوع الإصدار:** Hotfix Release  
**رقم الإصدار:** MERP.1.2026-HF1  
**التاريخ:** 14 يناير 2026  
**تاريخ الاعتماد:** 14 يناير 2026  
**الحالة:** Approved  
**Effective From:** 14 January 2026 (immediately upon approval)

---

## 1. نظرة عامة

يمثل هذا الإصدار **Hotfix Release** حرجًا لمعالجة تعارضات واختلافات جوهرية تم اكتشافها بين نسختي الوثيقة الرسمية (PDF و Word) للإصدار `MERP.1.2026`. تم إجراء مراجعة فنية شاملة كشفت عن وجود **11 تصحيحًا مصنّفًا حسب الخطورة (Critical/High/Medium)** يتطلب إصدارًا فوريًا لمنع أخطاء فادحة في التنفيذ الفني للمشروع.

### السبب الرئيسي للإصدار

تم رصد اختلافات كبيرة بين النسختين المعتمدتين من الوثيقة، مما يخالف مبدأ **"Single Source of Truth"** ويعرض المشروع لمخاطر أمنية وتقنية، أبرزها:

- **نقص كبير في القواعد الإلزامية** في نسخة Word مقارنة بـ PDF (Evidence: Count based on automated diff report - Appendix HF1-E1)
- **فقدان 4 أوامر SQL حيوية** متعلقة بعزل المستأجرين (Multi-Tenancy)
- **تناقضات في المصطلحات التقنية** (مثل `tenant_id` مقابل `id_tenant`)
- **ثغرات أمنية محتملة** في أمثلة الأكواد (SEC-04)

---

## 2. نطاق التصحيحات

**ملاحظة حوكمية هامة:** جميع التصحيحات المدرجة في هذا الإصدار إلزامية بغض النظر عن درجة الخطورة؛ التصنيف يُستخدم فقط لتحديد أولوية التنفيذ والتصحيح الفوري.

يتضمن هذا الإصدار **11 تصحيحًا** موزعة حسب الخطورة كالتالي:

| الخطورة | عدد التصحيحات | النسبة |
| :--- | :--- | :--- |
| **حرجة (Critical)** | 8 | 73% |
| **عالية (High)** | 2 | 18% |
| **متوسطة (Medium)** | 1 | 9% |
| **الإجمالي** | **11** | **100%** |

---

## 3. التصحيحات التفصيلية

### 3.1. التصحيحات الحرجة (Critical)

#### HF1-001: إزالة إشارات Draft والـ Placeholders

**الفئة:** Document Governance  
**الأقسام المتأثرة:** Cover Page, Document Header

**الوصف:**  
إزالة جميع ظهورات كلمة "Draft" و"يُملأ عند الاعتماد" من الوثيقة، وتعبئة الحقول الإلزامية التالية:
- `Last Updated`: 2026-01-14
- `Version`: 1.2026-HF1
- `Approved By`: Product Owner

**التأثير:**  
منع أي التباس حول حالة الوثيقة. Any reference to this document as Draft after this Hotfix constitutes a governance violation.

**الإجراء:** حذف وتعبئة

---

#### HF1-002: توحيد اسم عمود المستأجر

**الفئة:** Tenant Column Standardization  
**الأقسام المتأثرة:** Section 0.4.1, All SQL examples, Jobs examples

**الوصف:**  
التأكيد على أن **الاسم الوحيد المعتمد** لعمود المستأجر هو `tenant_id`. 

**القرار الحاكم:**
```
The ONLY approved tenant column name is: tenant_id
```

**الاستثناء الوحيد:**  
يُسمح بذكر `id_tenant` فقط كـ **Legacy column** داخل Conversion Plan خلال Phase A (كمرجع تاريخي لعملية النسخ).

**الممنوع:**
- استخدام `id_tenant` في أي جداول جديدة
- استخدامه في RLS policies
- استخدامه في المايغريشن الجديدة
- استخدامه في الأمثلة والـ Checklists والـ CI والـ Jobs

**التأثير:**  
منع أخطاء في تطبيق Row-Level Security (RLS) وعزل البيانات بين المستأجرين، مما قد يؤدي إلى severe data integrity failure.

**الإجراء:** إزالة استخدام `id_tenant` كعمود معتمد مع السماح بذكره التاريخي في خطة التحويل فقط

---

#### HF1-003: إضافة فقرة توحيد المفاهيم (Terminology Clarification)

**الفئة:** Terminology Clarification  
**الأقسام المتأثرة:** Section 0.4

**الوصف:**  
إضافة فقرة صريحة توضح الفرق بين المفاهيم المترابطة التالية:

| المفهوم | الوصف |
| :--- | :--- |
| **Tenant Identifier (UUID)** | UUID يمثل المستأجر |
| **Source** | Derived from subdomain (as defined in Tenant Resolution section) |
| **Database Column** | `tenant_id` |
| **PostgreSQL Session Setting** | `app.tenant_id` |

**ملاحظة مهمة:**  
هذه المفاهيم مترابطة لكنها **ليست مرادفات لغوية**، وأي خلط بينها يُعد خطأً تنفيذيًا.

**قاعدة حاكمة إضافية:**  
Tenant resolution methods are limited to what is explicitly documented in the Tenant Resolution section. Any new method requires a separate approved Hotfix.

**التأثير:**  
منع الخلط والارتباك في التنفيذ بين اسم العمود ومصدر القيمة والإعداد في الجلسة، ومنع الاجتهاد في إضافة طرق جديدة لتحديد المستأجر.

**الإجراء:** إضافة فقرة داخل Section 0.4 (أو إضافة Subsection جديد تحت 0.4) مع قاعدة حاكمة إضافية

---

#### HF1-004: تصحيح منطق CI Guard

**الفئة:** CI Guard Logic  
**الأقسام المتأثرة:** Section 0.4.1.1, CI/CD Pipelines

**الوصف:** تصحيح منطق البحث في CI Guard وتوسيع نطاقه:

ملاحظة: المثال التالي أمر Shell يُستخدم داخل خطوات تشغيل الـ CI، وقد تختلف طريقة تضمينه داخل YAML حسب منصة الـ CI.

**التصحيح:**
```bash
if grep -r -q --exclude-dir=vendor --exclude-dir=node_modules --exclude-dir=docs --exclude=*.md --exclude=*.txt "id_tenant" . 2>/dev/null; then
  echo "❌ ERROR: Forbidden legacy column name detected: 'id_tenant'. The ONLY approved tenant column name is: tenant_id."
  exit 1
fi
```


**القاعدة الصحيحة:**
- CI **يجب أن يفشل** عند العثور على `id_tenant` في أي مكان (migrations, jobs, application code)
- CI **يجب ألا يفشل** عند وجود `tenant_id`

**قاعدة حاكمة إضافية:**  
CI Guard يطبّق على code paths وليس على وثائق الحوكمة.

**التأثير:**  
منع مرور أكواد خاطئة تستخدم `id_tenant` إلى الإنتاج، مما قد يسبب فشل RLS.

**الإجراء:** تصحيح منطق البحث ورسالة الخطأ وتوسيع نطاق الفحص

---

#### HF1-005: تصحيح خطة التحويل (Conversion Plan)

**الفئة:** Conversion Plan  
**الأقسام المتأثرة:** Appendix - Tenant Column Conversion Plan

**الوصف:**  
تصحيح **Phase B** في خطة التحويل مع إضافة شرط:

**الخطأ الحالي:**
```sql
DROP COLUMN tenant_id; ❌
```

**التصحيح:**
```sql
-- This should only be run if the column 'id_tenant' exists
ALTER TABLE {table_name} DROP COLUMN IF EXISTS id_tenant; ✅
```

**قاعدة حاكمة إضافية:**  
Phase B MUST be executed only after Phase A is applied and verified, and only where `id_tenant` exists.

**التأثير:**  
منع حذف العمود الصحيح (`tenant_id`) بالخطأ، ومنع فشل السكربت في بيئة لا تحتوي على العمود القديم.

**الإجراء:** تصحيح الكود في Phase B وإضافة شرط التنفيذ

---

#### HF1-006: تصحيح أمثلة Jobs لاستخدام Parameter Binding (SEC-04)

**الفئة:** Security - SEC-04  
**الأقسام المتأثرة:** Section 0.4.4, All Job examples

**الوصف:**  
استبدال `string interpolation` بـ `parameter binding` في جميع أمثلة SQL:

**الخطأ الحالي (ثغرة SQL Injection):**
```php
DB::statement("SET LOCAL app.tenant_id = '{$this->tenantId}'");
```

**التصحيح (SEC-04 Compliant):**
```php
DB::statement(
    "SET LOCAL app.tenant_id = ?",
    [$this->tenantId]
);
```

**القاعدة الإلزامية:**
```
All SQL statements in this document MUST use parameter binding.
Any example violating this rule is considered a documentation defect.
```

**التأثير:**  
منع ثغرات SQL Injection التي قد تسمح بتجاوز آليات الأمان وعزل المستأجرين.

**الإجراء:** تصحيح جميع أمثلة الأكواد

---

#### HF1-007: توحيد صيغة Middleware Aliases

**الفئة:** Middleware Standardization  
**الأقسام المتأثرة:** Section 2 - Middleware

**الوصف:**  
توحيد الصيغة الرسمية الوحيدة لـ Middleware Aliases:

**الصيغة المعتمدة:**
```
module:FINANCE
permission:xyz
```

**الصيغ الممنوعة:**
- `FINANCE:module`
- `:.permission`
- أي تركيب عكسي أو مختصر

**القاعدة الحاكمة:**
```
Middleware aliases are part of the public contract. 
Any deviation is considered a breaking change.
```

**التأثير:**  
منع كسر العقود العامة (Public Contracts) وضمان التوافقية.

**الإجراء:** توحيد الصيغة في جميع الأمثلة

---

#### HF1-008: سحب وتجميد توزيع النسخ السابقة

**الفئة:** Document Distribution Governance  
**الأقسام المتأثرة:** All channels

**الوصف:**  
سحب فوري لجميع النسخ السابقة من الوثيقة:
- `MERP_1_2026_FINAL_APPROVED.pdf`
- `MERP_1_2026_FINAL_APPROVED.md.docx`

**الإجراءات الإلزامية:**
1. **Mark as superseded/deprecated** في GitHub
2. **Remove from default distribution paths** (Teams, OneDrive, Email)
3. **Restrict access or archive old artifacts**
4. **Notify team to delete local copies**

**آلية التحقق:**  
Verification: Team leads must confirm completion in a tracked GitHub Issue / Teams thread.

**القاعدة الحاكمة:**
```
Possession or distribution of superseded document versions 
after this Hotfix constitutes a governance violation.
```

**التأثير:**  
منع استخدام نسخ متعارضة ومتناقضة، وضمان أن `MERP.1.2026-HF1` هو المصدر الوحيد للحقيقة.

**الإجراء:** سحب وتجميد توزيع (مع آلية تحقق)

---

### 3.2. التصحيحات عالية الأهمية (High)

#### HF1-009: توحيد صياغة TenantContext

**الفئة:** TenantContext  
**الأقسام المتأثرة:** Section 0.4.3

**الوصف:**  
توحيد الصياغة اللغوية والتنفيذية لـ TenantContext:

**الصياغة النهائية:**
```
TenantContext middleware resolves the tenant UUID from the request 
(e.g. subdomain) and sets it into the PostgreSQL session using app.tenant_id.
```

**الممنوع:**
- ذكر `id_tenant`
- الخلط بين "اسم العمود" و"مصدر القيمة"

**التأثير:**  
توضيح الآلية وإزالة أي غموض أو تناقض في الشرح.

**الإجراء:** إعادة صياغة القسم

---

#### HF1-010: توحيد رموز أخطاء API

**الفئة:** API Error Codes  
**الأقسام المتأثرة:** Section 2 - API, Appendix A

**الوصف:**  
تحديد `API Contract` كـ **المصدر الوحيد للحقيقة** لرموز الأخطاء:

**الأكواد الرسمية:**
- `NOT_FOUND`
- `MODULE_DISABLED`
- `VALIDATION_ERROR`
- `BUSINESS_RULE_VIOLATION`
- `SERVER_ERROR`

**القاعدة:**
```
API Contract section is the authoritative source for all API Error Codes.
```

**الإجراء المطلوب:**
- تعديل Appendix (A) ليطابق الأسماء حرفيًا
- منع أي إعادة تسمية أو اختصارات

**التأثير:**  
منع التناقضات في معالجة الأخطاء بين الأقسام المختلفة.

**الإجراء:** توحيد المرجع

---

### 3.3. التصحيحات متوسطة الأهمية (Medium)

#### HF1-011: إضافة قاعدة عدم الاستثناء لـ SEC-04

**الفئة:** Security Rules  
**الأقسام المتأثرة:** Section 0.4.4, Security Section

**الوصف:**  
إضافة نص صريح يمنع أي استثناءات للقاعدة الأمنية SEC-04:

**القاعدة النهائية:**
```
There are NO exceptions to SEC-04.
Jobs, migrations, maintenance scripts, and examples are all subject to the same rule.
```

**التأثير:**  
إغلاق أي ثغرات محتملة ناتجة عن افتراض وجود استثناءات ضمنية.

**الإجراء:** إضافة قاعدة صريحة

---

## 4. جدول التغييرات (Hotfix Log)

| الرقم | التاريخ | القسم | السبب | الموافق |
| :--- | :--- | :--- | :--- | :--- |
| HF1-001 | 2026-01-14 | Cover Page | إزالة Draft وتعبئة الحقول | Product Owner |
| HF1-002 | 2026-01-14 | Section 0.4.1 | توحيد اسم عمود المستأجر | Product Owner |
| HF1-003 | 2026-01-14 | Section 0.4 | إضافة توضيح المصطلحات | Product Owner |
| HF1-004 | 2026-01-14 | Section 0.4.1.1 | تصحيح منطق CI Guard | Product Owner |
| HF1-005 | 2026-01-14 | Appendix | تصحيح خطة التحويل | Product Owner |
| HF1-006 | 2026-01-14 | Section 0.4.4 | تصحيح أمثلة Jobs (SEC-04) | Product Owner |
| HF1-007 | 2026-01-14 | Section 2 | توحيد Middleware Aliases | Product Owner |
| HF1-008 | 2026-01-14 | Distribution | سحب النسخ السابقة | Product Owner |
| HF1-009 | 2026-01-14 | Section 0.4.3 | توحيد صياغة TenantContext | Product Owner |
| HF1-010 | 2026-01-14 | Section 2, Appendix A | توحيد رموز أخطاء API | Product Owner |
| HF1-011 | 2026-01-14 | Section 0.4.4 | قاعدة عدم الاستثناء لـ SEC-04 | Product Owner |

---

## 5. التأثير على المشروع

### 5.1. المخاطر المعالجة

يعالج هذا الإصدار المخاطر الحرجة التالية:

1. **مخاطر أمنية:** ثغرات SQL Injection وفشل RLS
2. **مخاطر تكامل البيانات:** عزل غير صحيح بين المستأجرين
3. **مخاطر التنفيذ:** أخطاء في المايغريشن وحذف أعمدة خاطئة
4. **مخاطر الحوكمة:** وجود نسختين متعارضتين من الوثيقة

### 5.2. الإجراءات المطلوبة من الفريق

1. **تطبيق فوري** لجميع التصحيحات
2. **سحب النسخ السابقة** (PDF و Word) من جميع القنوات
3. **إبلاغ جميع أعضاء الفريق** بالإصدار الجديد
4. **مراجعة الأكواد الحالية** للتأكد من عدم وجود `id_tenant` أو `string interpolation` في SQL
5. **تحديث CI/CD pipelines** بمنطق CI Guard الجديد

---

## 6. الخلاصة

يمثل هذا الإصدار تصحيحًا حرجًا وضروريًا لضمان سلامة وأمان المشروع. التصحيحات المدرجة إلزامية لمنع أخطاء فادحة قد تؤدي إلى severe data integrity failure وثغرات أمنية حرجة.

### Final Sign-off (Governance Closure)

By approving MERP.1.2026-HF1, all prior versions of MERP.1.2026 are superseded and must not be used for implementation. Any deviation from the standards and identifiers defined in this Hotfix requires a new approved Hotfix release. This document is the single source of truth effective from the date stated above.

---

## Appendix HF1-E1: Evidence Report

**Automated Diff Analysis Results:**

| Metric | PDF | Word | Difference |
| :--- | :--- | :--- | :--- |
| Total Characters | 106,629 | 71,873 | 34,756 (33%) |
| Mandatory Rules ("يجب") | 72 | 5 | 67 |
| SQL Commands | 61 | 57 | 4 |
| `tenant_id` occurrences | 108 | 87 | 21 |
| `RLS` mentions | 44 | 23 | 21 |
| `BYPASSRLS` mentions | 8 | 2 | 6 |

**Analysis Method:** Automated text extraction and pattern matching using Python scripts  
**Date:** 14 January 2026  
**Validation:** Critical metrics manually spot-checked on 3 randomly selected pages/sections in each document.

---

**Prepared By:** Architecture & Governance Team  
**Reviewed By:** Product Owner  
**Approved By:** Product Owner  
**Approval Date:** 14 January 2026
