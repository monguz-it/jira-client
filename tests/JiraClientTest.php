<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

class JiraClientTest extends TestCase
{
    public function testAssertSuccessful_WithMultiStatusFailedEntry_Throws(): void
    {
        // Given: a 207 response where one entry failed
        $data = ['entries' => [
            ['issueKey' => 'PROJ-1', 'status' => 200],
            ['issueKey' => 'PROJ-2', 'status' => 400, 'errors' => ['Issues are on different boards']],
        ]];

        // When / Then: the partial failure is reported as an error
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Issues are on different boards');
        JiraClient::assertSuccessful(207, $data);
    }

    public function testAssertSuccessful_WithMultiStatusAllOk_DoesNotThrow(): void
    {
        // Given: a 207 response where every entry succeeded
        $data = ['entries' => [['issueKey' => 'PROJ-1', 'status' => 200]]];

        // When
        JiraClient::assertSuccessful(207, $data);

        // Then: no exception was thrown
        $this->addToAssertionCount(1);
    }

    public function testAssertSuccessful_WithHttpError_ThrowsFirstErrorMessage(): void
    {
        // Given: a 400 response with an error message
        $data = ['errorMessages' => ['Issue does not exist']];

        // When / Then
        $this->expectException(RuntimeException::class);
        $this->expectExceptionMessage('Jira API error: Issue does not exist');
        JiraClient::assertSuccessful(400, $data);
    }
}
