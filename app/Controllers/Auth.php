<?php
namespace App\Controllers;
use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        return view('auth/login');
    }

    public function cekLogin()
    {
        try {
            $email = $this->request->getPost('email');
            $password = (string) $this->request->getPost('password');

            $model = new UserModel();
            $user = $model->where('email', $email)->first();

            if ($user) {
                // Support password hash verify or plaintext temporarily
                if (password_verify($password, $user['password']) || $password === $user['password']) {
                    session()->set([
                        'id'         => $user['id'],
                        'username'   => $user['full_name'], // mapping full_name to username
                        'full_name'  => $user['full_name'],
                        'role'       => $user['role'],
                        'logged_in'  => true,
                        'isLoggedIn' => true,
                        'email'      => $user['email'],
                        'avatar'     => $user['avatar'] ?? null,
                    ]);

                    if ($user['role'] == 'admin') return redirect()->to('/admin');
                    if ($user['role'] == 'kasir') return redirect()->to('/cashier');
                    return redirect()->to('/customer');
                } else {
                    log_message('error', 'Login gagal: Password tidak cocok untuk email ' . $email);
                    return redirect()->back()->with('error', 'Username atau Password salah.');
                }
            } else {
                log_message('error', 'Login gagal: User tidak ditemukan dengan email ' . $email);
                return redirect()->back()->with('error', 'Username atau Password salah.');
            }
        } catch (\Exception $e) {
            log_message('error', 'Exception saat login: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage());
        }
    }

    public function register()
    {
        return view('auth/register');
    }

    public function saveRegister()
    {
        $model = new UserModel();

        $data = [
            'full_name' => $this->request->getPost('full_name'), // changed from name
            'email'     => $this->request->getPost('email'),
            'password'  => $this->request->getPost('password'),
            'role'      => 'customer'
        ];

        // Hash password before saving if validation passes
        if ($model->validate($data)) {
            $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
            $model->save($data);
            return redirect()->to('/login')->with('success', 'Register berhasil, silahkan login');
        } else {
            return redirect()->back()->withInput()->with('error', implode('<br>', $model->errors()));
        }
    }

    /**
     * Redirect user to Google OAuth consent screen
     */
    public function googleLogin()
    {
        $clientId = env('google_oauth_client_id');
        $redirectUri = env('google_redirect_url') ?: base_url('auth/callback');

        $params = [
            'client_id'     => $clientId,
            'redirect_uri'  => $redirectUri,
            'response_type' => 'code',
            'scope'         => 'openid email profile',
            'access_type'   => 'offline',
            'prompt'        => 'select_account',
        ];

        $googleAuthUrl = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query($params);
        return redirect()->to($googleAuthUrl);
    }

    /**
     * Handle Google OAuth callback
     */
    public function googleCallback()
    {
        $code = $this->request->getGet('code');

        if (empty($code)) {
            return redirect()->to('/login')->with('error', 'Login Google dibatalkan.');
        }

        $clientId     = env('google_oauth_client_id');
        $clientSecret = env('google_oauth_client_secret');
        $redirectUri  = env('google_redirect_url') ?: base_url('auth/callback');

        // 1. Exchange authorization code for tokens
        $tokenData = $this->exchangeCodeForToken($code, $clientId, $clientSecret, $redirectUri);

        if (!$tokenData || !isset($tokenData['access_token'])) {
            log_message('error', 'Google OAuth token exchange failed: ' . json_encode($tokenData));
            return redirect()->to('/login')->with('error', 'Gagal memproses login Google. Silakan coba lagi.');
        }

        // 2. Get user info from Google
        $googleUser = $this->getGoogleUserInfo($tokenData['access_token']);

        if (!$googleUser || !isset($googleUser['email'])) {
            log_message('error', 'Google user info failed: ' . json_encode($googleUser));
            return redirect()->to('/login')->with('error', 'Gagal mengambil data akun Google.');
        }

        // 3. Find or create user in database
        $model = new UserModel();
        $user = $model->where('email', $googleUser['email'])->first();

        if ($user) {
            // Existing user — update google_id & avatar if not set
            $updateData = [];
            if (empty($user['google_id'])) {
                $updateData['google_id'] = $googleUser['sub'] ?? $googleUser['id'] ?? null;
            }
            if (empty($user['avatar']) && !empty($googleUser['picture'])) {
                $updateData['avatar'] = $googleUser['picture'];
            }
            if (!empty($updateData)) {
                $model->skipValidation(true)->update($user['id'], $updateData);
                $user = array_merge($user, $updateData);
            }
        } else {
            // New user — create account as customer
            $newUserData = [
                'full_name' => $googleUser['name'] ?? ($googleUser['given_name'] ?? 'User'),
                'email'     => $googleUser['email'],
                'password'  => password_hash(bin2hex(random_bytes(16)), PASSWORD_DEFAULT), // random secure password
                'role'      => 'customer',
                'google_id' => $googleUser['sub'] ?? $googleUser['id'] ?? null,
                'avatar'    => $googleUser['picture'] ?? null,
            ];

            $model->skipValidation(true)->insert($newUserData);
            $user = $model->find($model->insertID());
        }

        // 4. Set session & redirect
        session()->set([
            'id'         => $user['id'],
            'username'   => $user['full_name'],
            'full_name'  => $user['full_name'],
            'role'       => $user['role'],
            'logged_in'  => true,
            'isLoggedIn' => true,
            'email'      => $user['email'],
            'avatar'     => $user['avatar'] ?? null,
        ]);

        if ($user['role'] == 'admin') return redirect()->to('/admin');
        if ($user['role'] == 'kasir') return redirect()->to('/cashier');
        return redirect()->to('/customer')->with('success', 'Login dengan Google berhasil! Selamat datang, ' . $user['full_name']);
    }

    /**
     * Exchange authorization code for access token using cURL
     */
    private function exchangeCodeForToken(string $code, string $clientId, string $clientSecret, string $redirectUri): ?array
    {
        $ch = curl_init('https://oauth2.googleapis.com/token');
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => http_build_query([
                'code'          => $code,
                'client_id'     => $clientId,
                'client_secret' => $clientSecret,
                'redirect_uri'  => $redirectUri,
                'grant_type'    => 'authorization_code',
            ]),
            CURLOPT_HTTPHEADER => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'cURL error during token exchange: ' . $error);
            return null;
        }

        return json_decode($response, true);
    }

    /**
     * Get user info from Google using access token
     */
    private function getGoogleUserInfo(string $accessToken): ?array
    {
        $ch = curl_init('https://www.googleapis.com/oauth2/v3/userinfo');
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_HTTPHEADER     => ['Authorization: Bearer ' . $accessToken],
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            log_message('error', 'cURL error during userinfo fetch: ' . $error);
            return null;
        }

        return json_decode($response, true);
    }

    public function logout()
    {
        session()->destroy();
        return redirect()->to('/login');
    }
}