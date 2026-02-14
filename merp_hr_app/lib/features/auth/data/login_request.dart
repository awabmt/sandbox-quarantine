/// DTO for login form data.
class LoginRequest {
  const LoginRequest({
    required this.companyCode,
    required this.email,
    required this.password,
  });

  final String companyCode;
  final String email;
  final String password;
}
