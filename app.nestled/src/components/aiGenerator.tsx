import { GoogleGenerativeAI } from "@google/generative-ai";


const genAI = new GoogleGenerativeAI(import.meta.env.VITE_GOOGLE_GEMINI_API_KEY);

const model = genAI.getGenerativeModel({ model: "gemini-2.5-flash-lite" });


async function main(prompt: string, setDescription: (description: string) => void): Promise<void> {
    try {

        const result = await model.generateContent(prompt);
        const response = await result.response;
        const text: string = response.text();

        setDescription(text);
    } catch (error) {
        console.error("Error generating content:", error);
    }
}

export default main;