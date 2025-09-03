<?php

namespace App\Enums;

/**
 * Service error codes template
 *
 * This template includes common error codes that most services will need.
 * Customize this enum by:
 * 1. Adding your service-specific error codes
 * 2. Removing common error codes that your service doesn't need
 * 3. Following the established naming conventions
 *
 * Naming convention:
 * - Use dot notation: 'resource.action.status' or 'category.error'
 * - Keep lowercase with dots/underscores as separators
 * - Group by feature/resource or HTTP status category
 * - Start with service/resource name for service-specific errors
 *
 * Examples:
 * - user.create.failed
 * - payment.process.declined
 * - saga.execution.timeout
 */
enum ErrorCode: string
{
    // Most common error codes (keep only what 80%+ of services will need)
    case VALIDATION_FAILED = 'validation.failed';
    case INTERNAL_ERROR = 'internal.error';
    case MODEL_NOT_FOUND = 'model.not_found';
    case UNAUTHORIZED = 'unauthorized';
    case REDIS_CONNECTION_FAILED = 'redis.connection.failed';

    //Service Specific Errors - Add your service-specific error codes below
    // Example patterns:
    // case RESOURCE_CREATE_FAILED = 'resource.create.failed';
    // case RESOURCE_UPDATE_FAILED = 'resource.update.failed';
    // case RESOURCE_DELETE_FAILED = 'resource.delete.failed';
    // case INVALID_CREDENTIALS = 'auth.invalid_credentials';
    // case ACCOUNT_INACTIVE = 'auth.account_inactive';
}
