import { createContext, useState } from "react";

const AuthContext = createContext({});

export const AuthProvider = ({ children }: { children: React.ReactNode }) => {
    const [auth, setAuth] = useState({});

    return (
        <AuthContext.Provider value={{ auth, setAuth }}> {/* these are the values that will be available to all components that consume this context */}
            {children}
        </AuthContext.Provider>
    );
}

export default AuthContext;