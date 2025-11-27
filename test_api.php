<?php

class ApiTester
{
    private $baseUrl;
    private $token;
    private $username;
    private $password;

    public function __construct($baseUrl)
    {
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->username = 'test_user_' . time();
        $this->password = 'password123';
    }

    private function request($method, $endpoint, $data = [], $useToken = false)
    {
        $url = $this->baseUrl . $endpoint;
        $ch = curl_init($url);
        
        $headers = ['Content-Type: application/json'];
        if ($useToken && $this->token) {
            $headers[] = 'Authorization: Bearer ' . $this->token;
        }

        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'DELETE') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'DELETE');
        }

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_errno($ch)) {
            echo "Error: " . curl_error($ch) . "\n";
        }
        
        curl_close($ch);
        
        return ['code' => $httpCode, 'body' => json_decode($response, true)];
    }

    public function run()
    {
        echo "Starting API Tests on {$this->baseUrl}...\n\n";

        $this->testRegister();
        $this->testLogin();
        $this->testSettings();
        $this->testRecords();
        
        echo "\nAll Tests Completed.\n";
    }

    private function assert($condition, $message)
    {
        if ($condition) {
            echo "[PASS] $message\n";
        } else {
            echo "[FAIL] $message\n";
            exit(1);
        }
    }

    private function testRegister()
    {
        echo "Testing Register...\n";
        $res = $this->request('POST', '/api/register', [
            'username' => $this->username,
            'password' => $this->password
        ]);
        
        $this->assert($res['code'] === 200, "HTTP Status is 200");
        $this->assert($res['body']['success'] === true, "Success is true");
        $this->assert(!empty($res['body']['token']), "Token received");
        
        // Store token for next steps (though usually we login to get it)
        $this->token = $res['body']['token'];
    }

    private function testLogin()
    {
        echo "Testing Login...\n";
        // Clear token to test login properly
        $this->token = null;
        
        $res = $this->request('POST', '/api/login', [
            'username' => $this->username,
            'password' => $this->password
        ]);

        $this->assert($res['code'] === 200, "HTTP Status is 200");
        $this->assert($res['body']['success'] === true, "Success is true");
        $this->assert(!empty($res['body']['token']), "Token received");
        
        $this->token = $res['body']['token'];
    }

    private function testSettings()
    {
        echo "Testing Settings...\n";
        
        // Update
        $res = $this->request('POST', '/api/settings', [
            'difficulty' => 'advanced',
            'playbackSpeed' => 1.5,
            'voiceName' => 'Puck'
        ], true);
        $this->assert($res['body']['success'] === true, "Update settings success");

        // Get
        $res = $this->request('GET', '/api/settings', [], true);
        $this->assert($res['body']['data']['difficulty'] === 'advanced', "Difficulty updated");
        $this->assert($res['body']['data']['playbackSpeed'] == 1.5, "Playback speed updated");
    }

    private function testRecords()
    {
        echo "Testing Records...\n";
        
        // Create
        $content = "Hello World " . time();
        $res = $this->request('POST', '/api/records', [
            'type' => 'sentence',
            'content' => $content,
            'source_scenario' => 'test'
        ], true);
        $this->assert($res['body']['success'] === true, "Create record success");
        $id = $res['body']['data']['id'];

        // List
        $res = $this->request('GET', '/api/records', [], true);
        $found = false;
        foreach ($res['body']['data'] as $record) {
            if ($record['id'] == $id) {
                $found = true;
                break;
            }
        }
        $this->assert($found, "Record found in list");

        // Delete
        $res = $this->request('DELETE', "/api/records/$id", [], true);
        $this->assert($res['body']['success'] === true, "Delete record success");
        
        // Verify Delete
        $res = $this->request('GET', '/api/records', [], true);
        $found = false;
        foreach ($res['body']['data'] as $record) {
            if ($record['id'] == $id) {
                $found = true;
                break;
            }
        }
        $this->assert(!$found, "Record gone after delete");
    }
}

// Run the tests
// Default to localhost:8085 if not provided
$url = isset($argv[1]) ? $argv[1] : 'http://127.0.0.1:8080';
$tester = new ApiTester($url);
$tester->run();
