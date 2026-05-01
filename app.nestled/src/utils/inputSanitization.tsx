function inputSanitization(input: string): string {
    // Remove leading and trailing whitespace
    let sanitizedInput = input.trim();

    // Replace multiple spaces with a single space
    sanitizedInput = sanitizedInput.replace(/\s+/g, ' ');
    // Remove any special characters except for basic punctuation
    sanitizedInput = sanitizedInput.replace(/[^a-zA-Z0-9\s.,'-]/g, '');
    return sanitizedInput;
}

export default inputSanitization;   
